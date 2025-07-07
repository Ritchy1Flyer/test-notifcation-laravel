<?php

namespace App\Http\Controllers;

use App\Models\PharmacyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PharmacyRequestController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        $requests = $user->pharmacyRequests()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pharmacy-requests.index', compact('requests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pharmacy-requests.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'medications' => 'required|string|max:1000',
            'medical_reason' => 'required|string|max:1000',
            'estimated_amount' => 'nullable|numeric|min:0|max:9999.99',
            'doctor_name' => 'nullable|string|max:255',
            'prescription_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';
        $validated['request_number'] = 'REQ-' . date('Y') . '-' . str_pad(PharmacyRequest::count() + 1, 6, '0', STR_PAD_LEFT);

        // Gérer l'upload du fichier
        if ($request->hasFile('prescription_file')) {
            $validated['prescription_file'] = $request->file('prescription_file')->store('prescriptions', 'public');
        }

        $pharmacyRequest = PharmacyRequest::create($validated);

        return redirect()->route('pharmacy-requests.show', $pharmacyRequest)
            ->with('success', 'Votre demande a été créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PharmacyRequest $pharmacyRequest)
    {
        // Vérifier que l'utilisateur peut voir cette demande
        // if ($pharmacyRequest->user_id !== Auth::id()) {
        //     abort(403, 'Vous n\'êtes pas autorisé à voir cette demande.');
        // }

        return view('pharmacy-requests.show', compact('pharmacyRequest'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PharmacyRequest $pharmacyRequest)
    {
        // Vérifier que l'utilisateur peut modifier cette demande
        if ($pharmacyRequest->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cette demande.');
        }

        // Seules les demandes en attente peuvent être modifiées
        if ($pharmacyRequest->status !== 'pending') {
            return redirect()->route('pharmacy-requests.show', $pharmacyRequest)
                ->with('error', 'Cette demande ne peut plus être modifiée.');
        }

        return view('pharmacy-requests.edit', compact('pharmacyRequest'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PharmacyRequest $pharmacyRequest)
    {
        // Vérifier que l'utilisateur peut modifier cette demande
        if ($pharmacyRequest->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cette demande.');
        }

        // Seules les demandes en attente peuvent être modifiées
        if ($pharmacyRequest->status !== 'pending') {
            return redirect()->route('pharmacy-requests.show', $pharmacyRequest)
                ->with('error', 'Cette demande ne peut plus être modifiée.');
        }

        $validated = $request->validate([
            'medications' => 'required|string|max:1000',
            'medical_reason' => 'required|string|max:1000',
            'estimated_amount' => 'nullable|numeric|min:0|max:9999.99',
            'doctor_name' => 'nullable|string|max:255',
            'prescription_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // Gérer l'upload du fichier
        if ($request->hasFile('prescription_file')) {
            // Supprimer l'ancien fichier s'il existe
            if ($pharmacyRequest->prescription_file) {
                Storage::disk('public')->delete($pharmacyRequest->prescription_file);
            }
            $validated['prescription_file'] = $request->file('prescription_file')->store('prescriptions', 'public');
        }

        $pharmacyRequest->update($validated);

        return redirect()->route('pharmacy-requests.show', $pharmacyRequest)
            ->with('success', 'Votre demande a été mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PharmacyRequest $pharmacyRequest)
    {
        // Vérifier que l'utilisateur peut supprimer cette demande
        if ($pharmacyRequest->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à supprimer cette demande.');
        }

        // Seules les demandes en attente peuvent être supprimées
        if ($pharmacyRequest->status !== 'pending') {
            return redirect()->route('pharmacy-requests.show', $pharmacyRequest)
                ->with('error', 'Cette demande ne peut pas être supprimée.');
        }

        // Supprimer le fichier s'il existe
        if ($pharmacyRequest->prescription_file) {
            Storage::disk('public')->delete($pharmacyRequest->prescription_file);
        }

        $pharmacyRequest->delete();

        return redirect()->route('pharmacy-requests.index')
            ->with('success', 'Votre demande a été supprimée avec succès.');
    }
}
