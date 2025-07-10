@extends('layouts.admin')

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Dashboard Administration</h2>
                        <div class="text-muted mt-1">Vue d'ensemble du système</div>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Nouvel utilisateur
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <!-- Statistiques principales -->
                <div class="row row-deck row-cards mb-4">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Utilisateurs</div>
                                    <div class="ms-auto lh-1">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="1" />
                                                    <circle cx="12" cy="5" r="1" />
                                                    <circle cx="12" cy="19" r="1" />
                                                </svg>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="{{ route('admin.users.index') }}">Voir
                                                    tous</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-0 me-2">{{ $stats['users']['total'] }}</div>
                                    <div class="me-auto">
                                        <span class="text-green d-inline-flex align-items-center lh-1">
                                            +{{ $stats['users']['new_this_month'] }}
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="22,7 13.5,15.5 8.5,10.5 2,17" />
                                                <polyline points="16,7 22,7 22,13" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Demandes en attente</div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-3 me-2 text-warning">{{ $stats['requests']['pending'] }}</div>
                                    <div class="me-auto">
                                        @if ($stats['requests']['pending'] > 0)
                                            <span class="badge bg-warning">Action requise</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Total demandes</div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-3 me-2">{{ $stats['requests']['total'] }}</div>
                                    <div class="me-auto">
                                        <span class="text-green d-inline-flex align-items-center lh-1">
                                            +{{ $stats['requests']['today'] }} aujourd'hui
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Montant total</div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-3 me-2">{{ number_format($stats['requests']['total_amount'], 0) }} €
                                    </div>
                                    <div class="me-auto">
                                        <span class="text-muted">Ce mois</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row row-deck row-cards">
                    <!-- Graphique des demandes -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Évolution des demandes</h3>
                            </div>
                            <div class="card-body">
                                <div id="chart-requests" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Demandes récentes -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Demandes récentes</h3>
                                <div class="card-actions">
                                    <a href="{{ route('admin.pharmacy-requests.index') }}"
                                        class="btn btn-outline-primary btn-sm">
                                        Voir toutes
                                    </a>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                @forelse($recentRequests as $request)
                                    <div class="d-flex align-items-center p-3 border-bottom">
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $request->request_number }}</div>
                                            <div class="text-muted">{{ $request->user->name }}</div>
                                            <small class="text-muted">{{ $request->created_at->diffForHumans() }}</small>
                                        </div>
                                        <div class="ms-auto">
                                            {!! $request->status_badge !!}
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4">
                                        <div class="empty">
                                            <p class="empty-title">Aucune demande récente</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Utilisateurs récents -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Nouveaux utilisateurs</h3>
                                <div class="card-actions">
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary btn-sm">
                                        Voir tous
                                    </a>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                @forelse($recentUsers as $user)
                                    <div class="d-flex align-items-center p-3 border-bottom">
                                        <span class="avatar me-3">{{ substr($user->name, 0, 2) }}</span>
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $user->name }}</div>
                                            <div class="text-muted">{{ $user->email }}</div>
                                            <small class="text-muted">Inscrit
                                                {{ $user->created_at->diffForHumans() }}</small>
                                        </div>
                                        <div class="ms-auto">
                                            <span
                                                class="badge bg-{{ $user->role === 'admin' ? 'red' : 'blue' }}">{{ ucfirst($user->role) }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4">
                                        <div class="empty">
                                            <p class="empty-title">Aucun nouvel utilisateur</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Actions rapides</h3>
                            </div>
                            <div class="card-body">
                                <div class="list-group list-group-flush">
                                    <a href="{{ route('admin.pharmacy-requests.index', ['status' => 'pending']) }}"
                                        class="list-group-item list-group-item-action d-flex align-items-center">
                                        <span class="me-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-warning"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <polyline points="12,6 12,12 16,14" />
                                            </svg>
                                        </span>
                                        <div class="flex-fill">
                                            <div>Demandes en attente</div>
                                            <div class="text-muted">{{ $stats['requests']['pending'] }} demandes à traiter
                                            </div>
                                        </div>
                                    </a>
                                    <a href="{{ route('admin.users.create') }}"
                                        class="list-group-item list-group-item-action d-flex align-items-center">
                                        <span class="me-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <circle cx="9" cy="7" r="4" />
                                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                <path d="M16 11l2 2l4 -4" />
                                            </svg>
                                        </span>
                                        <div class="flex-fill">
                                            <div>Créer un utilisateur</div>
                                            <div class="text-muted">Ajouter un nouvel utilisateur</div>
                                        </div>
                                    </a>
                                    <a href="{{ route('admin.reports') }}"
                                        class="list-group-item list-group-item-action d-flex align-items-center">
                                        <span class="me-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <line x1="4" y1="19" x2="20" y2="19" />
                                                <polyline points="4,15 8,9 12,11 16,6 20,10" />
                                            </svg>
                                        </span>
                                        <div class="flex-fill">
                                            <div>Rapports</div>
                                            <div class="text-muted">Voir les statistiques détaillées</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Graphique des demandes
            const chartData = @json($chartData);

            window.ApexCharts && (new ApexCharts(document.getElementById('chart-requests'), {
                chart: {
                    type: "area",
                    fontFamily: 'inherit',
                    height: 300,
                    parentHeightOffset: 0,
                    toolbar: {
                        show: false,
                    },
                    animations: {
                        enabled: false
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                fill: {
                    opacity: .16,
                    type: 'solid'
                },
                stroke: {
                    width: 2,
                    lineCap: "round",
                    curve: "smooth",
                },
                series: [{
                    name: "Demandes",
                    data: chartData.values
                }],
                tooltip: {
                    theme: 'dark'
                },
                grid: {
                    padding: {
                        top: -20,
                        right: 0,
                        left: -4,
                        bottom: -4
                    },
                    strokeDashArray: 4,
                },
                xaxis: {
                    labels: {
                        padding: 0,
                    },
                    tooltip: {
                        enabled: false
                    },
                    axisBorder: {
                        show: false,
                    },
                    categories: chartData.labels,
                },
                yaxis: {
                    labels: {
                        padding: 4
                    },
                },
                colors: [tabler.getColor("primary")],
                legend: {
                    show: false,
                },
            })).render();
        });
    </script>
@endsection
