@extends('layouts.app')

@section('title', 'Mes Demandes de Pharmacie')

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Mes Demandes de Pharmacie</h2>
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
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l5 5l10 -10" />
                                </svg>
                            </div>
                            <div>{{ session('success') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Numéro</th>
                                    <th>Date</th>
                                    <th>Médicaments</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th class="w-1">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $request)
                                    <tr>
                                        <td>
                                            <strong>{{ $request->request_number }}</strong>
                                        </td>
                                        <td>
                                            <div>{{ $request->created_at->format('d/m/Y') }}</div>
                                            <div class="text-muted">{{ $request->created_at->format('H:i') }}</div>
                                        </td>
                                        <td>
                                            <span>{{ $request->medications->count() }}
                                                médicament(s)</span>
                                        </td>
                                        <td>
                                            <strong>{{ number_format($request->estimated_amount, 0, ',', ' ') }}
                                                FCFA</strong>
                                        </td>
                                        <td>
                                            @switch($request->status)
                                                @case('pending')
                                                    <span class="badge bg-warning">En attente</span>
                                                @break

                                                @case('approved')
                                                    <span class="badge bg-success">Approuvée</span>
                                                @break

                                                @case('rejected')
                                                    <span class="badge bg-danger">Rejetée</span>
                                                @break

                                                @case('partial')
                                                    <span class="badge bg-info">Partielle</span>
                                                @break
                                            @endswitch
                                        </td>
                                        <td>
                                            <div class="btn-list flex-nowrap">
                                                <a href="{{ route('pharmacy-requests-users.show', $request) }}"
                                                    class="btn btn-sm btn-primary">
                                                    Voir
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <div class="empty">
                                                    <div class="empty-icon">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                            height="24" viewBox="0 0 24 24" stroke-width="2"
                                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <circle cx="12" cy="12" r="9" />
                                                            <path d="m9 12 2 2 4-4" />
                                                        </svg>
                                                    </div>
                                                    <p class="empty-title">Aucune demande trouvée</p>
                                                    <p class="empty-subtitle text-muted">
                                                        Vous n'avez pas encore fait de demande de pharmacie.
                                                    </p>
                                                    <div class="empty-action">
                                                        <a href="{{ route('pharmacy-requests-users.create') }}"
                                                            class="btn btn-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <line x1="12" y1="5" x2="12"
                                                                    y2="19" />
                                                                <line x1="5" y1="12" x2="19"
                                                                    y2="12" />
                                                            </svg>
                                                            Créer ma première demande
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if ($requests->hasPages())
                            <div class="card-footer d-flex align-items-center">
                                {{ $requests->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endsection
