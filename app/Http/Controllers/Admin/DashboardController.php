<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PharmacyRequest;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'admin']);
    // }

    public function index()
    {
        // Statistiques générales
        $stats = [
            'users' => [
                'total' => User::count(),
                'new_this_month' => User::whereMonth('created_at', now()->month)->count(),
            ],
            'requests' => [
                'total' => PharmacyRequest::count(),
                'pending' => PharmacyRequest::where('status', 'pending')->count(),
                'approved' => PharmacyRequest::where('status', 'approved')->count(),
                'rejected' => PharmacyRequest::where('status', 'rejected')->count(),
                'today' => PharmacyRequest::whereDate('created_at', today())->count(),
                'total_amount' => PharmacyRequest::whereMonth('created_at', now()->month)
                    ->sum('estimated_amount') ?? 0,
            ]
        ];

        // Demandes récentes
        $recentRequests = PharmacyRequest::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Utilisateurs récents
        $recentUsers = User::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Données pour le graphique (derniers 7 jours)
        $chartData = $this->getChartData();

        return view('admin.dashboard', compact(
            'stats',
            'recentRequests',
            'recentUsers',
            'chartData'
        ));
    }

    private function getChartData()
    {
        $days = collect();
        $values = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = PharmacyRequest::whereDate('created_at', $date)->count();

            $days->push($date->format('d/m'));
            $values->push($count);
        }

        return [
            'labels' => $days->toArray(),
            'values' => $values->toArray()
        ];
    }
}
