<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PharmacyRequest;
use App\Models\PharmacyRequestMedication;
use App\Notifications\MedicationApproved;
use App\Notifications\MedicationRejected;
use App\Notifications\PharmacyRequestStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PharmacyRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = PharmacyRequest::with(['user', 'medications.medication']);

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'pending' => PharmacyRequest::where('status', 'pending')->count(),
            'approved' => PharmacyRequest::where('status', 'approved')->count(),
            'rejected' => PharmacyRequest::where('status', 'rejected')->count(),
            'partial' => PharmacyRequest::where('status', 'partial')->count(),
        ];

        return view('admin.pharmacy-requests.index', compact('requests', 'stats'));
    }

    public function show(PharmacyRequest $pharmacyRequest)
    {
        $pharmacyRequest->load(['medications.medication', 'user', 'validator']);

        return view('admin.pharmacy-requests.show', compact('pharmacyRequest'));
    }

    public function updateMedication(Request $request, PharmacyRequest $pharmacyRequest, $medicationId)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'quantity_approved' => 'nullable|integer|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $requestMedication = PharmacyRequestMedication::where('pharmacy_request_id', $pharmacyRequest->id)
            ->where('medication_id', $medicationId)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            if ($request->action === 'approve') {
                $quantityApproved = $request->quantity_approved ?? $requestMedication->quantity_requested;

                // Vérifier le stock
                if ($requestMedication->medication->stock_quantity < $quantityApproved) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stock insuffisant'
                    ], 400);
                }

                // Décrémenter le stock
                $requestMedication->medication->decrement('stock_quantity', $quantityApproved);

                $requestMedication->update([
                    'status' => 'approved',
                    'quantity_approved' => $quantityApproved,
                    'notes' => $request->notes,
                    'validated_by' => auth()->id(),
                    'validated_at' => now(),
                ]);

                // Notification d'approbation
                $pharmacyRequest->user->notify(new MedicationApproved($requestMedication));
            } else {
                $requestMedication->update([
                    'status' => 'rejected',
                    'quantity_approved' => 0,
                    'notes' => $request->notes,
                    'validated_by' => auth()->id(),
                    'validated_at' => now(),
                ]);

                // Notification de rejet
                $pharmacyRequest->user->notify(new MedicationRejected($requestMedication));
            }

            // Mettre à jour le statut global de la demande
            $this->updateRequestStatus($pharmacyRequest);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Médicament ' . ($request->action === 'approve' ? 'approuvé' : 'rejeté') . ' avec succès'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function bulkUpdate(Request $request, PharmacyRequest $pharmacyRequest)
    {
        $request->validate([
            'medications' => 'required|array',
            'medications.*.id' => 'required|exists:pharmacy_request_medications,id',
            'medications.*.action' => 'required|in:approve,reject',
            'medications.*.quantity_approved' => 'nullable|integer|min:0',
            'medications.*.notes' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            foreach ($request->medications as $medicationData) {
                $requestMedication = PharmacyRequestMedication::findOrFail($medicationData['id']);

                if ($medicationData['action'] === 'approve') {
                    $quantityApproved = $medicationData['quantity_approved'] ?? $requestMedication->quantity_requested;

                    if ($requestMedication->medication->stock_quantity < $quantityApproved) {
                        throw new \Exception("Stock insuffisant pour {$requestMedication->medication->name}");
                    }

                    $requestMedication->medication->decrement('stock_quantity', $quantityApproved);

                    $requestMedication->update([
                        'status' => 'approved',
                        'quantity_approved' => $quantityApproved,
                        'notes' => $medicationData['notes'] ?? null,
                        'validated_by' => auth()->id(),
                        'validated_at' => now(),
                    ]);

                    $pharmacyRequest->user->notify(new MedicationApproved($requestMedication));
                } else {
                    $requestMedication->update([
                        'status' => 'rejected',
                        'quantity_approved' => 0,
                        'notes' => $medicationData['notes'] ?? null,
                        'validated_by' => auth()->id(),
                        'validated_at' => now(),
                    ]);

                    $pharmacyRequest->user->notify(new MedicationRejected($requestMedication));
                }
            }

            $this->updateRequestStatus($pharmacyRequest);

            DB::commit();

            return redirect()->back()->with('success', 'Médicaments traités avec succès');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    private function updateRequestStatus(PharmacyRequest $pharmacyRequest)
    {
        $medications = $pharmacyRequest->medications;
        $totalMedications = $medications->count();
        $approvedMedications = $medications->where('status', 'approved')->count();
        $rejectedMedications = $medications->where('status', 'rejected')->count();

        $oldStatus = $pharmacyRequest->status;

        if ($approvedMedications === $totalMedications) {
            $newStatus = 'approved';
        } elseif ($rejectedMedications === $totalMedications) {
            $newStatus = 'rejected';
        } elseif ($approvedMedications > 0 || $rejectedMedications > 0) {
            $newStatus = 'partial';
        } else {
            $newStatus = 'pending';
        }

        if ($oldStatus !== $newStatus) {
            $pharmacyRequest->update([
                'status' => $newStatus,
                'validated_by' => auth()->id(),
                'validated_at' => now(),
            ]);

            // Notification de changement de statut
            $pharmacyRequest->user->notify(new PharmacyRequestStatusChanged($pharmacyRequest, $oldStatus, $newStatus));
        }
    }
}
