<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function index()
    {
        $user = auth()->user();

        // Statistiques utilisateur
        $stats = [
            'total' => $user->pharmacyRequests()->count(),
            'pending' => $user->pharmacyRequests()->where('status', 'pending')->count(),
            'approved' => $user->pharmacyRequests()->where('status', 'approved')->count(),
            'rejected' => $user->pharmacyRequests()->where('status', 'rejected')->count(),
            'total_amount' => $user->pharmacyRequests()->sum('estimated_amount') ?? 0,
        ];

        // Demandes récentes
        $recentRequests = $user->pharmacyRequests()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Notifications récentes
        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentRequests', 'notifications'));
    }
}
