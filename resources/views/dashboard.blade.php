@extends('layouts.app')

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">
                            Bonjour {{ Auth::user()->name }} 👋
                        </h2>
                        <div class="text-muted mt-1">Voici un aperçu de vos demandes de pharmacie</div>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('pharmacy-requests-users.create') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Nouvelle demande
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <!-- Statistiques -->
                <div class="row row-deck row-cards mb-4">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Total demandes</div>
                                </div>
                                <div class="h1 mb-3">{{ $stats['total'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-primary" style="width: 100%" role="progressbar">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ms-2">
                                        <small class="text-muted">100%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">En attente</div>
                                </div>
                                <div class="h1 mb-3 text-warning">{{ $stats['pending'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-warning"
                                                style="width: {{ $stats['total'] > 0 ? ($stats['pending'] / $stats['total']) * 100 : 0 }}%"
                                                role="progressbar"></div>
                                        </div>
                                    </div>
                                    <div class="ms-2">
                                        <small
                                            class="text-muted">{{ $stats['total'] > 0 ? round(($stats['pending'] / $stats['total']) * 100) : 0 }}%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Approuvées</div>
                                </div>
                                <div class="h1 mb-3 text-success">{{ $stats['approved'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-success"
                                                style="width: {{ $stats['total'] > 0 ? ($stats['approved'] / $stats['total']) * 100 : 0 }}%"
                                                role="progressbar"></div>
                                        </div>
                                    </div>
                                    <div class="ms-2">
                                        <small
                                            class="text-muted">{{ $stats['total'] > 0 ? round(($stats['approved'] / $stats['total']) * 100) : 0 }}%</small>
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
                                <div class="h1 mb-3 text-primary">{{ number_format($stats['total_amount'], 2) }} €</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-primary" style="width: 75%" role="progressbar">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ms-2">
                                        <small class="text-muted">Estimé</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row row-deck row-cards">
                    <!-- Demandes récentes -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Demandes récentes</h3>
                                <div class="card-actions">
                                    <a href="{{ route('pharmacy-requests-users.index') }}"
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
                                            <div class="text-muted">{{ Str::limit($request->medications, 50) }}</div>
                                            <small class="text-muted">{{ $request->created_at->diffForHumans() }}</small>
                                        </div>
                                        <div class="ms-auto">
                                            {!! $request->status_badge !!}
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4">
                                        <div class="empty">
                                            <p class="empty-title">Aucune demande</p>
                                            <p class="empty-subtitle text-muted">Vous n'avez pas encore fait de demande.
                                            </p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Actions rapides</h3>
                            </div>
                            <div class="card-body">
                                <div class="list-group list-group-flush">
                                    <a href="{{ route('pharmacy-requests-users.create') }}"
                                        class="list-group-item list-group-item-action d-flex align-items-center">
                                        <span class="me-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="5" y1="12" x2="19" y2="12" />
                                            </svg>
                                        </span>
                                        <div class="flex-fill">
                                            <div>Nouvelle demande</div>
                                            <div class="text-muted">Créer une demande de bon</div>
                                        </div>
                                    </a>
                                    <a href="{{ route('pharmacy-requests-users.index') }}"
                                        class="list-group-item list-group-item-action d-flex align-items-center">
                                        <span class="me-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M9 11l3 3l8 -8" />
                                                <path
                                                    d="M20 12v6a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h9" />
                                            </svg>
                                        </span>
                                        <div class="flex-fill">
                                            <div>Mes demandes</div>
                                            <div class="text-muted">Voir toutes mes demandes</div>
                                        </div>
                                    </a>
                                    <a href="{{ route('profile.show') }}"
                                        class="list-group-item list-group-item-action d-flex align-items-center">
                                        <span class="me-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-info" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <circle cx="12" cy="12" r="9" />
                                                <circle cx="12" cy="10" r="3" />
                                                <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" />
                                            </svg>
                                        </span>
                                        <div class="flex-fill">
                                            <div>Mon profil</div>
                                            <div class="text-muted">Gérer mes informations</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Notifications -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Notifications récentes</h3>
                            </div>
                            <div class="card-body p-0">
                                @forelse($notifications as $notification)
                                    <div class="d-flex align-items-center p-3 border-bottom">
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">
                                                {{ $notification->data['message'] ?? 'Notification' }}</div>
                                            <small
                                                class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                        </div>
                                        @if (!$notification->read_at)
                                            <div class="ms-auto">
                                                <span class="badge bg-primary badge-pill">Nouveau</span>
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <div class="text-center py-4">
                                        <div class="empty">
                                            <p class="empty-title">Aucune notification</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
