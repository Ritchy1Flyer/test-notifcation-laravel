<?php

namespace App\Http\Controllers;

use App\Models\PharmacyRequest;
use App\Models\PharmacyRequestMedication;
use App\Models\Medication;
use App\Notifications\MedicationQuantityUpdated;
use App\Notifications\MedicationApproved;
use App\Notifications\MedicationRejected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PharmacyRequestMedicationController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    //     $this->middleware('admin')->except(['index', 'show']);
    // }

    /**
     * Display medications for a specific pharmacy request
     */
    public function index(PharmacyRequest $pharmacyRequest)
    {
        // Vérifier les permissions
        if (!Auth::user()->is_admin && $pharmacyRequest->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $medications = $pharmacyRequest->medications()
            ->withPivot(['quantity_requested', 'quantity_approved', 'status', 'notes'])
            ->get();

        return view('pharmacy-request-medications.index', compact('pharmacyRequest', 'medications'));
    }

    /**
     * Show specific medication in a pharmacy request
     */
    public function show(PharmacyRequest $pharmacyRequest, Medication $medication)
    {
        // Vérifier les permissions
        if (!Auth::user()->is_admin && $pharmacyRequest->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $medicationRequest = $pharmacyRequest->medications()
            ->withPivot(['quantity_requested', 'quantity_approved', 'status', 'notes'])
            ->where('medication_id', $medication->id)
            ->first();

        if (!$medicationRequest) {
            abort(404, 'Médicament non trouvé dans cette demande.');
        }

        return view('pharmacy-request-medications.show', compact('pharmacyRequest', 'medication', 'medicationRequest'));
    }

    /**
     * Update medication status and quantity (Admin only)
     */
    public function update(Request $request, PharmacyRequest $pharmacyRequest, Medication $medication)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected,partial',
            'quantity_approved' => 'nullable|integer|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        // Vérifier que le médicament existe dans la demande
        $medicationRequest = $pharmacyRequest->medications()
            ->where('medication_id', $medication->id)
            ->first();

        if (!$medicationRequest) {
            abort(404, 'Médicament non trouvé dans cette demande.');
        }

        DB::beginTransaction();

        try {
            // Mettre à jour le pivot
            $pharmacyRequest->medications()->updateExistingPivot($medication->id, [
                'status' => $validated['status'],
                'quantity_approved' => $validated['quantity_approved'] ?? 0,
                'notes' => $validated['notes'],
                'validated_by' => Auth::id(),
                'validated_at' => now(),
            ]);

            // Mettre à jour le stock si approuvé
            if ($validated['status'] === 'approved' && $validated['quantity_approved']) {
                if ($medication->stock_quantity >= $validated['quantity_approved']) {
                    $medication->decrement('stock_quantity', $validated['quantity_approved']);
                } else {
                    throw new \Exception('Stock insuffisant pour ' . $medication->name);
                }
            }

            // Vérifier si toutes les demandes de médicaments sont traitées
            $pendingMedications = $pharmacyRequest->medications()
                ->wherePivot('status', 'pending')
                ->count();

            if ($pendingMedications === 0) {
                // Déterminer le statut global de la demande
                $approvedCount = $pharmacyRequest->medications()
                    ->wherePivot('status', 'approved')
                    ->count();

                $totalCount = $pharmacyRequest->medications()->count();

                if ($approvedCount === $totalCount) {
                    $pharmacyRequest->update(['status' => 'approved']);
                } elseif ($approvedCount > 0) {
                    $pharmacyRequest->update(['status' => 'partial']);
                } else {
                    $pharmacyRequest->update(['status' => 'rejected']);
                }
            }

            DB::commit();

            // Envoyer la notification appropriée
            $user = $pharmacyRequest->user;
            switch ($validated['status']) {
                case 'approved':
                    $user->notify(new MedicationApproved($pharmacyRequest, $medication, $validated['quantity_approved']));
                    break;
                case 'rejected':
                    $user->notify(new MedicationRejected($pharmacyRequest, $medication, $validated['notes']));
                    break;
                case 'partial':
                    $user->notify(new MedicationQuantityUpdated($pharmacyRequest, $medication, $validated['quantity_approved']));
                    break;
            }

            return redirect()
                ->route('admin.pharmacy-requests.show', $pharmacyRequest)
                ->with('success', 'Médicament mis à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()
                ->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Bulk update medications (Admin only)
     */
    public function bulkUpdate(Request $request, PharmacyRequest $pharmacyRequest)
    {
        $validated = $request->validate([
            'medications' => 'required|array',
            'medications.*.id' => 'required|exists:medications,id',
            'medications.*.status' => 'required|in:pending,approved,rejected,partial',
            'medications.*.quantity_approved' => 'nullable|integer|min:0',
            'medications.*.notes' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            foreach ($validated['medications'] as $medicationData) {
                $medication = Medication::find($medicationData['id']);

                // Vérifier que le médicament existe dans la demande
                $medicationRequest = $pharmacyRequest->medications()
                    ->where('medication_id', $medication->id)
                    ->first();

                if (!$medicationRequest) {
                    continue;
                }

                // Mettre à jour le pivot
                $pharmacyRequest->medications()->updateExistingPivot($medication->id, [
                    'status' => $medicationData['status'],
                    'quantity_approved' => $medicationData['quantity_approved'] ?? 0,
                    'notes' => $medicationData['notes'] ?? null,
                    'validated_by' => Auth::id(),
                    'validated_at' => now(),
                ]);

                // Mettre à jour le stock si approuvé
                if ($medicationData['status'] === 'approved' && $medicationData['quantity_approved']) {
                    if ($medication->stock_quantity >= $medicationData['quantity_approved']) {
                        $medication->decrement('stock_quantity', $medicationData['quantity_approved']);
                    } else {
                        throw new \Exception('Stock insuffisant pour ' . $medication->name);
                    }
                }

                // Envoyer la notification
                $user = $pharmacyRequest->user;
                switch ($medicationData['status']) {
                    case 'approved':
                        $user->notify(new MedicationApproved($pharmacyRequest, $medication, $medicationData['quantity_approved']));
                        break;
                    case 'rejected':
                        $user->notify(new MedicationRejected($pharmacyRequest, $medication, $medicationData['notes']));
                        break;
                    case 'partial':
                        $user->notify(new MedicationQuantityUpdated($pharmacyRequest, $medication, $medicationData['quantity_approved']));
                        break;
                }
            }

            // Mettre à jour le statut global de la demande
            $pendingMedications = $pharmacyRequest->medications()
                ->wherePivot('status', 'pending')
                ->count();

            if ($pendingMedications === 0) {
                $approvedCount = $pharmacyRequest->medications()
                    ->wherePivot('status', 'approved')
                    ->count();

                $totalCount = $pharmacyRequest->medications()->count();

                if ($approvedCount === $totalCount) {
                    $pharmacyRequest->update(['status' => 'approved']);
                } elseif ($approvedCount > 0) {
                    $pharmacyRequest->update(['status' => 'partial']);
                } else {
                    $pharmacyRequest->update(['status' => 'rejected']);
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.pharmacy-requests.show', $pharmacyRequest)
                ->with('success', 'Médicaments mis à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()
                ->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }
}
