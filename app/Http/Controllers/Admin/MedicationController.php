<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MedicationController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'admin']);
    // }

    public function index(Request $request)
    {
        $query = Medication::query();

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('generic_name', 'like', "%{$search}%")
                    ->orWhere('manufacturer', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->available();
            } elseif ($request->availability === 'out_of_stock') {
                $query->where('stock_quantity', '<=', 0);
            }
        }

        $medications = $query->orderBy('name')->paginate(20);

        $categories = Medication::distinct()->pluck('category')->filter()->sort();

        $stats = [
            'total' => Medication::count(),
            'available' => Medication::available()->count(),
            'out_of_stock' => Medication::where('stock_quantity', '<=', 0)->count(),
            'low_stock' => Medication::where('stock_quantity', '>', 0)->where('stock_quantity', '<=', 10)->count(),
        ];

        return view('admin.medications.index', compact('medications', 'categories', 'stats'));
    }

    public function create()
    {
        return view('admin.medications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'generic_name' => 'nullable|string|max:255',
            'dosage' => 'nullable|string|max:100',
            'form' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'manufacturer' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'requires_prescription' => 'boolean',
            'is_available' => 'boolean',
            'expiry_date' => 'nullable|date|after:today',
            'barcode' => 'nullable|string|max:50|unique:medications,barcode'
        ]);

        Medication::create($validated);

        return redirect()->route('admin.medications.index')
            ->with('success', 'Médicament ajouté avec succès.');
    }

    public function show(Medication $medication)
    {
        $medication->load('pharmacyRequestMedications.pharmacyRequest.user');
        return view('admin.medications.show', compact('medication'));
    }

    public function edit(Medication $medication)
    {
        return view('admin.medications.edit', compact('medication'));
    }

    public function update(Request $request, Medication $medication)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'generic_name' => 'nullable|string|max:255',
            'dosage' => 'nullable|string|max:100',
            'form' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'manufacturer' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'requires_prescription' => 'boolean',
            'is_available' => 'boolean',
            'expiry_date' => 'nullable|date|after:today',
            'barcode' => 'nullable|string|max:50|unique:medications,barcode,' . $medication->id
        ]);

        $medication->update($validated);

        return redirect()->route('admin.medications.index')
            ->with('success', 'Médicament mis à jour avec succès.');
    }

    public function destroy(Medication $medication)
    {
        try {
            $medication->delete();
            return redirect()->route('admin.medications.index')
                ->with('success', 'Médicament supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('admin.medications.index')
                ->with('error', 'Impossible de supprimer ce médicament car il est utilisé dans des demandes.');
        }
    }

    public function import()
    {
        return view('admin.medications.import');
    }

    public function processImport(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        try {
            $file = $request->file('csv_file');
            $csvData = array_map('str_getcsv', file($file->getRealPath()));
            $header = array_shift($csvData);

            $imported = 0;
            $errors = [];

            foreach ($csvData as $index => $row) {
                $data = array_combine($header, $row);

                $validator = Validator::make($data, [
                    'name' => 'required|string|max:255',
                    'generic_name' => 'nullable|string|max:255',
                    'dosage' => 'nullable|string|max:100',
                    'form' => 'required|string|max:100',
                    'description' => 'nullable|string',
                    'price' => 'nullable|numeric|min:0',
                    'stock_quantity' => 'required|integer|min:0',
                    'manufacturer' => 'nullable|string|max:255',
                    'category' => 'nullable|string|max:100',
                    'requires_prescription' => 'nullable|boolean',
                    'is_available' => 'nullable|boolean',
                    'expiry_date' => 'nullable|date',
                    'barcode' => 'nullable|string|max:50'
                ]);

                if ($validator->fails()) {
                    $errors[] = "Ligne " . ($index + 2) . ": " . implode(', ', $validator->errors()->all());
                    continue;
                }

                // Convertir les valeurs booléennes
                $data['requires_prescription'] = filter_var($data['requires_prescription'] ?? true, FILTER_VALIDATE_BOOLEAN);
                $data['is_available'] = filter_var($data['is_available'] ?? true, FILTER_VALIDATE_BOOLEAN);

                try {
                    Medication::create($data);
                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Ligne " . ($index + 2) . ": Erreur lors de l'insertion - " . $e->getMessage();
                }
            }

            $message = "{$imported} médicaments importés avec succès.";
            if (!empty($errors)) {
                $message .= " " . count($errors) . " erreurs rencontrées.";
            }

            return redirect()->route('admin.medications.index')
                ->with('success', $message)
                ->with('import_errors', $errors);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'import CSV', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Erreur lors de l\'import du fichier CSV: ' . $e->getMessage());
        }
    }
}
