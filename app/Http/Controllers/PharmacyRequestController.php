<?php

namespace App\Http\Controllers;

use App\Models\PharmacyRequest;
use App\Models\Medication;
use App\Models\PharmacyRequestMedication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PharmacyRequestController extends Controller
{
    public function create()
    {
        return view('pharmacy-requests.create');
    }

    public function index()
    {
        $requests = PharmacyRequest::with(['medications.medication', 'user'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pharmacy-requests.index', compact('requests'));
    }

    public function show($id)
    {
        $pharmacyRequest = PharmacyRequest::with(['medications.medication', 'user', 'validator'])->findOrFail($id);

        return view('pharmacy-requests.show', compact('pharmacyRequest'));
    }


    public function downloadPrescription(PharmacyRequest $pharmacyRequest)
    {
        // if ($pharmacyRequest->user_id !== auth()->id() && !auth()->user()->is_admin) {
        //     abort(403);
        // }

        // if (!$pharmacyRequest->prescription_file) {
        //     abort(404);
        // }

        // if (!Storage::disk('public')->exists($pharmacyRequest->prescription_file)) {
        //     abort(404, 'Fichier non trouvé');
        // }

        return Storage::disk('public')->download($pharmacyRequest->prescription_file);
    }

    public function downloadApprovedMedications(PharmacyRequest $pharmacyRequest)
    {
        // if ($pharmacyRequest->user_id !== auth()->id() && !auth()->user()->is_admin) {
        //     abort(403);
        // }

        // Charger les médicaments approuvés
        $pharmacyRequest->load(['medications.medication']);
        $approvedMedications = $pharmacyRequest->medications->where('status', 'approved');

        if ($approvedMedications->isEmpty()) {
            return back()->with('error', 'Aucun médicament approuvé à télécharger.');
        }

        // Générer le contenu du fichier
        $content = "LISTE DES MÉDICAMENTS APPROUVÉS\n";
        $content .= "=====================================\n\n";
        $content .= "Demande: {$pharmacyRequest->request_number}\n";
        $content .= "Date: " . $pharmacyRequest->created_at->format('d/m/Y à H:i') . "\n";
        $content .= "Patient: {$pharmacyRequest->user->name}\n\n";

        $total = 0;
        foreach ($approvedMedications as $item) {
            $subtotal = $item->medication->price * $item->quantity_approved;
            $total += $subtotal;

            $content .= "- {$item->medication->name}\n";
            if ($item->medication->generic_name) {
                $content .= "  Nom générique: {$item->medication->generic_name}\n";
            }
            $content .= "  Dosage: {$item->medication->dosage}\n";
            $content .= "  Forme: {$item->medication->form}\n";
            $content .= "  Quantité approuvée: {$item->quantity_approved}\n";
            $content .= "  Prix unitaire: " . number_format($item->medication->price, 0, ',', ' ') . " FCFA\n";
            $content .= "  Sous-total: " . number_format($subtotal, 0, ',', ' ') . " FCFA\n";
            if ($item->notes) {
                $content .= "  Notes: {$item->notes}\n";
            }
            $content .= "\n";
        }

        $content .= "TOTAL: " . number_format($total, 0, ',', ' ') . " FCFA\n";

        // Créer le fichier temporaire
        $filename = "medicaments_approuves_{$pharmacyRequest->request_number}.txt";

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
}
