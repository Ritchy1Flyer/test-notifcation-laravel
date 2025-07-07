@extends('layouts.admin')

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Gestion des demandes de pharmacie</h2>
                        <div class="text-muted mt-1">{{ $requests->total() }} demandes au total</div>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <div class="d-flex">
                                <input type="search" class="form-control d-inline-block w-9 me-3"
                                    placeholder="Rechercher..." id="searchInput">
                                <select class="form-select w-auto" id="statusFilter">
                                    <option value="">Tous les statuts</option>
                                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En
                                        attente</option>
                                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                                        Approuvées</option>
                                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                                        Rejetées</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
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

                <!-- Statistiques -->
                <div class="row row-deck row-cards mb-4">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Total</div>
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
                                    @if ($stats['pending'] > 0)
                                        <div class="ms-auto lh-1">
                                            <span class="badge bg-warning">Action requise</span>
                                        </div>
                                    @endif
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
                                    <div class="subheader">Rejetées</div>
                                </div>
                                <div class="h1 mb-3 text-danger">{{ $stats['rejected'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-danger"
                                                style="width: {{ $stats['total'] > 0 ? ($stats['rejected'] / $stats['total']) * 100 : 0 }}%"
                                                role="progressbar"></div>
                                        </div>
                                    </div>
                                    <div class="ms-2">
                                        <small
                                            class="text-muted">{{ $stats['total'] > 0 ? round(($stats['rejected'] / $stats['total']) * 100) : 0 }}%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Liste des demandes -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Liste des demandes</h3>
                        <div class="card-actions">
                            <form method="GET" class="d-flex gap-2">
                                <input type="search" class="form-control" name="search" placeholder="Rechercher..."
                                    value="{{ request('search') }}">
                                <select class="form-select" name="status">
                                    <option value="">Tous</option>
                                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En
                                        attente</option>
                                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                                        Approuvées</option>
                                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                                        Rejetées</option>
                                </select>
                                <button type="submit" class="btn btn-primary">Filtrer</button>
                            </form>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>N° Demande</th>
                                    <th>Utilisateur</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Montant</th>
                                    <th>Validé par</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $request)
                                    <tr>
                                        <td>
                                            <strong>{{ $request->request_number }}</strong>
                                        </td>
                                        <td>
                                            <div class="d-flex py-1 align-items-center">
                                                <span class="avatar me-2">{{ substr($request->user->name, 0, 2) }}</span>
                                                <div class="flex-fill">
                                                    <div class="font-weight-medium">{{ $request->user->name }}</div>
                                                    <div class="text-muted">{{ $request->user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>{{ $request->created_at->format('d/m/Y') }}</div>
                                            <div class="text-muted">{{ $request->created_at->format('H:i') }}</div>
                                        </td>
                                        <td>
                                            {!! $request->status_badge !!}
                                        </td>
                                        <td>
                                            @if ($request->estimated_amount)
                                                <span
                                                    class="text-success">{{ number_format($request->estimated_amount, 2) }}
                                                    €</span>
                                            @else
                                                <span class="text-muted">Non spécifié</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($request->validator)
                                                <div class="text-truncate">
                                                    <strong>{{ $request->validator->name }}</strong>
                                                </div>
                                                <div class="text-muted">{{ $request->validated_at->format('d/m/Y H:i') }}
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-list flex-nowrap">
                                                <a href="{{ route('admin.pharmacy-requests.show', $request) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm"
                                                        width="24" height="24" viewBox="0 0 24 24"
                                                        stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                        <path
                                                            d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                    </svg>
                                                    Voir
                                                </a>
                                                @if ($request->status === 'pending')
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                            data-bs-toggle="dropdown">
                                                            Actions
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <button class="dropdown-item text-success"
                                                                onclick="quickUpdateStatus({{ $request->id }}, 'approved')">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="icon icon-sm me-2" width="24"
                                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                                    stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <path d="M5 12l5 5l10 -10" />
                                                                </svg>
                                                                Approuver
                                                            </button>
                                                            <button class="dropdown-item text-danger"
                                                                onclick="quickUpdateStatus({{ $request->id }}, 'rejected')">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="icon icon-sm me-2" width="24"
                                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                                    stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <path d="M18 6l-12 12" />
                                                                    <path d="M6 6l12 12" />
                                                                </svg>
                                                                Rejeter
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="empty">
                                                <div class="empty-img">
                                                    <img src="/placeholder.svg?height=128&width=128" height="128"
                                                        alt="">
                                                </div>
                                                <p class="empty-title">Aucune demande trouvée</p>
                                                <p class="empty-subtitle text-muted">
                                                    @if (request()->filled('search') || request()->filled('status'))
                                                        Aucune demande ne correspond à vos critères de recherche.
                                                    @else
                                                        Il n'y a pas encore de demandes de pharmacie.
                                                    @endif
                                                </p>
                                                @if (request()->filled('search') || request()->filled('status'))
                                                    <div class="empty-action">
                                                        <a href="{{ route('admin.pharmacy-requests.index') }}"
                                                            class="btn btn-outline-secondary">
                                                            Voir toutes les demandes
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($requests->hasPages())
                        <div class="card-footer">
                            {{ $requests->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour validation rapide -->
    <div class="modal fade" id="quickStatusModal" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <form id="quickStatusForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" id="quickModalIcon"
                            width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 9v2m0 4v.01" />
                            <path
                                d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" />
                        </svg>
                        <h3 id="quickModalTitle">Confirmer l'action</h3>
                        <div class="text-muted" id="quickModalText">Êtes-vous sûr de vouloir effectuer cette action ?
                        </div>
                        <input type="hidden" name="status" id="quickStatusInput">
                    </div>
                    <div class="modal-footer">
                        <div class="w-100">
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn w-100" data-bs-dismiss="modal">Annuler</button>
                                </div>
                                <div class="col">
                                    <button type="submit" class="btn w-100" id="quickStatusSubmitBtn">Confirmer</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function quickUpdateStatus(requestId, status) {
            const modal = new bootstrap.Modal(document.getElementById('quickStatusModal'));
            const form = document.getElementById('quickStatusForm');
            const title = document.getElementById('quickModalTitle');
            const text = document.getElementById('quickModalText');
            const input = document.getElementById('quickStatusInput');
            const submitBtn = document.getElementById('quickStatusSubmitBtn');
            const icon = document.getElementById('quickModalIcon');

            // Construire l'URL correcte pour la route
            form.action = `{{ url('admin/pharmacy-requests') }}/${requestId}/status`;
            input.value = status;

            if (status === 'approved') {
                title.textContent = 'Approuver la demande';
                text.textContent = 'Cette demande sera marquée comme approuvée et l\'utilisateur sera notifié.';
                submitBtn.textContent = 'Approuver';
                submitBtn.className = 'btn btn-success w-100';
                icon.className = 'icon mb-2 text-success icon-lg';
                icon.innerHTML = '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/>';
            } else {
                title.textContent = 'Rejeter la demande';
                text.textContent = 'Cette demande sera marquée comme rejetée et l\'utilisateur sera notifié.';
                submitBtn.textContent = 'Rejeter';
                submitBtn.className = 'btn btn-danger w-100';
                icon.className = 'icon mb-2 text-danger icon-lg';
                icon.innerHTML =
                    '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12"/><path d="M6 6l12 12"/>';
            }

            modal.show();
        }

        // Filtrage en temps réel
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');

            if (searchInput && statusFilter) {
                function updateFilters() {
                    const search = searchInput.value;
                    const status = statusFilter.value;

                    const url = new URL(window.location);
                    if (search) {
                        url.searchParams.set('search', search);
                    } else {
                        url.searchParams.delete('search');
                    }

                    if (status) {
                        url.searchParams.set('status', status);
                    } else {
                        url.searchParams.delete('status');
                    }

                    window.location.href = url.toString();
                }

                let searchTimeout;
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(updateFilters, 500);
                });

                statusFilter.addEventListener('change', updateFilters);
            }
        });
    </script>
@endsection
