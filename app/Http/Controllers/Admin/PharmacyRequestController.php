<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PharmacyRequest;
use App\Notifications\PharmacyRequestStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PharmacyRequestController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'admin']);
    // }

    public function index(Request $request)
    {
        $query = PharmacyRequest::with(['user', 'validator']);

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

        // Statistiques
        $stats = [
            'total' => PharmacyRequest::count(),
            'pending' => PharmacyRequest::where('status', 'pending')->count(),
            'approved' => PharmacyRequest::where('status', 'approved')->count(),
            'rejected' => PharmacyRequest::where('status', 'rejected')->count(),
        ];

        return view('admin.pharmacy-requests.index', compact('requests', 'stats'));
    }

    public function show(PharmacyRequest $pharmacyRequest)
    {
        $pharmacyRequest->load(['user', 'validator']);
        return view('admin.pharmacy-requests.show', compact('pharmacyRequest'));
    }

    public function updateStatus(Request $request, PharmacyRequest $pharmacyRequest)
    {
        try {
            // Log pour debug
            Log::info('Tentative de mise à jour du statut', [
                'request_id' => $pharmacyRequest->id,
                'new_status' => $request->status,
                'admin_id' => auth()->id()
            ]);

            $request->validate([
                'status' => 'required|in:approved,rejected',
                'admin_comment' => 'nullable|string|max:500'
            ]);

            $pharmacyRequest->update([
                'status' => $request->status,
                'admin_comment' => $request->admin_comment,
                'validated_by' => auth()->id(),
                'validated_at' => now()
            ]);

            // Envoyer notification à l'utilisateur
            try {
                $pharmacyRequest->user->notify(new PharmacyRequestStatusChanged($pharmacyRequest));
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'envoi de notification', [
                    'error' => $e->getMessage(),
                    'request_id' => $pharmacyRequest->id
                ]);
            }

            $statusText = $request->status === 'approved' ? 'approuvée' : 'rejetée';

            return redirect()->back()
                ->with('success', "La demande a été {$statusText} avec succès.");
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour du statut', [
                'error' => $e->getMessage(),
                'request_id' => $pharmacyRequest->id
            ]);

            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de la mise à jour du statut.');
        }
    }
}
