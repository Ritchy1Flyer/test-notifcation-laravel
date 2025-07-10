<?php

namespace App\Livewire;

use App\Models\Medication;
use App\Models\PharmacyRequest;
use App\Models\PharmacyRequestMedication;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class PharmacyRequestCreate extends Component
{
    use WithFileUploads;

    // Propriétés pour la recherche et filtrage
    public $search = '';
    public $selectedCategory = '';

    // Propriétés pour les médicaments sélectionnés
    public $selectedMedications = [];
    public $quantities = [];

    // Propriétés pour les informations médicales
    public $medical_reason = '';
    public $doctor_name = '';
    public $prescription_file;

    // Propriétés calculées
    public $totalItems = 0;
    public $totalPrice = 0;

    protected $rules = [
        'medical_reason' => 'required|string|max:1000',
        'doctor_name' => 'nullable|string|max:255',
        'prescription_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'selectedMedications' => 'required|array|min:1',
    ];

    protected $messages = [
        'medical_reason.required' => 'La raison médicale est obligatoire.',
        'selectedMedications.required' => 'Vous devez sélectionner au moins un médicament.',
        'selectedMedications.min' => 'Vous devez sélectionner au moins un médicament.',
    ];

    public function mount()
    {
        $this->calculateTotals();
    }

    public function updatedSearch()
    {
        // La recherche se met à jour automatiquement grâce à Livewire
    }

    public function toggleMedication($medicationId)
    {
        if (in_array($medicationId, $this->selectedMedications)) {
            // Retirer le médicament
            $this->selectedMedications = array_diff($this->selectedMedications, [$medicationId]);
            unset($this->quantities[$medicationId]);
        } else {
            // Ajouter le médicament
            $this->selectedMedications[] = $medicationId;
            $this->quantities[$medicationId] = 1;
        }

        $this->calculateTotals();

        // Empêcher la fermeture de l'accordéon
        $this->dispatch('prevent-accordion-close');
    }

    public function increaseQuantity($medicationId)
    {
        $medication = Medication::find($medicationId);
        if ($this->quantities[$medicationId] < $medication->stock_quantity) {
            $this->quantities[$medicationId]++;
            $this->calculateTotals();
        }

        // Empêcher la fermeture de l'accordéon
        $this->dispatch('prevent-accordion-close');
    }

    public function decreaseQuantity($medicationId)
    {
        if ($this->quantities[$medicationId] > 1) {
            $this->quantities[$medicationId]--;
            $this->calculateTotals();
        }

        // Empêcher la fermeture de l'accordéon
        $this->dispatch('prevent-accordion-close');
    }

    public function updatedQuantities()
    {
        // Valider les quantités
        foreach ($this->quantities as $medicationId => $quantity) {
            $medication = Medication::find($medicationId);
            if ($quantity > $medication->stock_quantity) {
                $this->quantities[$medicationId] = $medication->stock_quantity;
            } elseif ($quantity < 1) {
                $this->quantities[$medicationId] = 1;
            }
        }
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $this->totalItems = 0;
        $this->totalPrice = 0;

        foreach ($this->selectedMedications as $medicationId) {
            $medication = Medication::find($medicationId);
            if ($medication) {
                $quantity = $this->quantities[$medicationId] ?? 1;

                $this->totalItems += $quantity;
                $this->totalPrice += $medication->price * $quantity;
            }
        }
    }

    public function submit()
    {
        $this->validate();

        DB::beginTransaction();

        try {
            // Générer le numéro de demande
            $requestNumber = 'REQ-' . date('Y') . '-' . str_pad(
                PharmacyRequest::whereYear('created_at', date('Y'))->count() + 1,
                6,
                '0',
                STR_PAD_LEFT
            );

            // Créer la demande
            $pharmacyRequest = PharmacyRequest::create([
                'user_id' => auth()->id(),
                'request_number' => $requestNumber,
                'status' => 'pending',
                'medical_reason' => $this->medical_reason,
                'doctor_name' => $this->doctor_name,
                'estimated_amount' => $this->totalPrice,
            ]);

            // Upload du fichier d'ordonnance dans le dossier public
            if ($this->prescription_file) {
                $path = $this->prescription_file->store('prescriptions', 'public');
                $pharmacyRequest->update(['prescription_file' => $path]);
            }

            // Ajouter les médicaments
            foreach ($this->selectedMedications as $medicationId) {
                $medication = Medication::find($medicationId);
                if ($medication) {
                    $quantity = $this->quantities[$medicationId] ?? 1;

                    // Vérifier le stock disponible
                    if ($medication->stock_quantity < $quantity) {
                        throw new \Exception("Stock insuffisant pour {$medication->name}");
                    }

                    PharmacyRequestMedication::create([
                        'pharmacy_request_id' => $pharmacyRequest->id,
                        'medication_id' => $medicationId,
                        'quantity_requested' => $quantity,
                        'status' => 'pending',
                    ]);
                }
            }

            DB::commit();

            session()->flash('success', 'Demande créée avec succès. Numéro: ' . $requestNumber);
            return redirect()->route('pharmacy-requests-users.show', $pharmacyRequest);
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        // Récupérer les médicaments avec filtrage
        $medications = Medication::where('is_available', true)
            ->where('stock_quantity', '>', 0)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('generic_name', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        // Récupérer les médicaments sélectionnés avec leurs détails
        $selectedMedicationsDetails = [];
        foreach ($this->selectedMedications as $medicationId) {
            $medication = Medication::find($medicationId);
            if ($medication) {
                $selectedMedicationsDetails[] = [
                    'medication' => $medication,
                    'quantity' => $this->quantities[$medicationId] ?? 1,
                    'subtotal' => $medication->price * ($this->quantities[$medicationId] ?? 1)
                ];
            }
        }

        return view('livewire.pharmacy-request-create', [
            'medications' => $medications,
            'selectedMedicationsDetails' => $selectedMedicationsDetails,
        ]);
    }
}
