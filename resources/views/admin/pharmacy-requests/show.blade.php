@extends('layouts.admin')

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">Administration - Demande de pharmacie</div>
                        <h2 class="page-title">{{ $pharmacyRequest->request_number }}</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('admin.pharmacy-requests.index') }}" class="btn btn-outline-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l14 0" />
                                    <path d="M5 12l6 6" />
                                    <path d="M5 12l6 -6" />
                                </svg>
                                Retour à la liste
                            </a>
                            @if ($pharmacyRequest->status === 'pending')
                                <div class="btn-group">
                                    <button type="button" class="btn btn-success"
                                        onclick="updateStatus({{ $pharmacyRequest->id }}, 'approved')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M5 12l5 5l10 -10" />
                                        </svg>
                                        Approuver
                                    </button>
                                    <button type="button" class="btn btn-danger"
                                        onclick="updateStatus({{ $pharmacyRequest->id }}, 'rejected')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                        Rejeter
                                    </button>
                                </div>
                            @endif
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

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M18 6l-12 12" />
                                    <path d="M6 6l12 12" />
                                </svg>
                            </div>
                            <div>{{ session('error') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <div class="row row-deck row-cards">
                    <!-- Informations utilisateur -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations utilisateur</h3>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <span
                                        class="avatar bg-primary text-white">{{ substr($pharmacyRequest->user->name, 0, 2) }}</span>
                                    <div class="ms-3">
                                        <div class="fw-bold">{{ $pharmacyRequest->user->name }}</div>
                                        <div class="text-muted">{{ $pharmacyRequest->user->email }}</div>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <strong>Membre depuis :</strong>
                                    {{ $pharmacyRequest->user->created_at->format('d/m/Y') }}
                                </div>
                                <div class="mb-2">
                                    <strong>Nombre de demandes :</strong>
                                    {{ $pharmacyRequest->user->pharmacyRequests->count() }}
                                </div>
                            </div>
                        </div>

                        <!-- Statut de validation -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Statut de validation</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Statut actuel</label>
                                    <div>{!! $pharmacyRequest->status_badge !!}</div>
                                </div>
                                @if ($pharmacyRequest->validated_at)
                                    <div class="mb-3">
                                        <label class="form-label">Validé le</label>
                                        <div>{{ $pharmacyRequest->validated_at->format('d/m/Y à H:i') }}</div>
                                    </div>
                                @endif
                                @if ($pharmacyRequest->validator)
                                    <div class="mb-3">
                                        <label class="form-label">Validé par</label>
                                        <div>{{ $pharmacyRequest->validator->name }}</div>
                                    </div>
                                @endif
                                @if ($pharmacyRequest->admin_comment)
                                    <div class="mb-3">
                                        <label class="form-label">Commentaire</label>
                                        <div
                                            class="alert alert-{{ $pharmacyRequest->status === 'approved' ? 'success' : 'danger' }}">
                                            {{ $pharmacyRequest->admin_comment }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Détails de la demande -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Détails de la demande</h3>
                                <div class="card-actions">
                                    <span class="text-muted">Créée le
                                        {{ $pharmacyRequest->created_at->format('d/m/Y à H:i') }}</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>N° de demande :</strong></div>
                                    <div class="col-sm-9">
                                        <span class="badge bg-blue-lt">{{ $pharmacyRequest->request_number }}</span>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Médicaments :</strong></div>
                                    <div class="col-sm-9">
                                        <div class="border rounded p-3 bg-light">{{ $pharmacyRequest->medications }}</div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Raison médicale :</strong></div>
                                    <div class="col-sm-9">
                                        <div class="border rounded p-3 bg-light">{{ $pharmacyRequest->medical_reason }}
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Montant estimé :</strong></div>
                                    <div class="col-sm-9">
                                        @if ($pharmacyRequest->estimated_amount)
                                            <span
                                                class="text-success fw-bold">{{ number_format($pharmacyRequest->estimated_amount, 2) }}
                                                €</span>
                                        @else
                                            <span class="text-muted">Non spécifié</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Médecin :</strong></div>
                                    <div class="col-sm-9">{{ $pharmacyRequest->doctor_name ?? 'Non spécifié' }}</div>
                                </div>
                                @if ($pharmacyRequest->prescription_file)
                                    <div class="row mb-3">
                                        <div class="col-sm-3"><strong>Ordonnance :</strong></div>
                                        <div class="col-sm-9">
                                            <a href="{{ Storage::url($pharmacyRequest->prescription_file) }}"
                                                target="_blank" class="btn btn-outline-primary btn-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm"
                                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                    <path
                                                        d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                </svg>
                                                Voir le fichier
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour validation -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="statusForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title" id="statusModalTitle"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="status" id="statusInput">
                        <div class="mb-3">
                            <label class="form-label">Commentaire</label>
                            <textarea class="form-control" name="admin_comment" rows="3" placeholder="Ajoutez un commentaire (optionnel)"></textarea>
                            <small class="form-hint">Ce commentaire sera visible par l'utilisateur et inclus dans l'email
                                de notification.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn" id="statusSubmitBtn">Confirmer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateStatus(requestId, status) {
            console.log('updateStatus called with:', requestId, status);

            const modal = new bootstrap.Modal(document.getElementById('statusModal'));
            const form = document.getElementById('statusForm');
            const title = document.getElementById('statusModalTitle');
            const input = document.getElementById('statusInput');
            const submitBtn = document.getElementById('statusSubmitBtn');

            // Construire l'URL avec la route Laravel
            const url = "{{ route('admin.pharmacy-requests.update-status', ':id') }}".replace(':id', requestId);
            console.log('Form action URL:', url);

            form.action = url;
            input.value = status;

            if (status === 'approved') {
                title.textContent = 'Approuver la demande';
                submitBtn.textContent = 'Approuver';
                submitBtn.className = 'btn btn-success';
            } else {
                title.textContent = 'Rejeter la demande';
                submitBtn.textContent = 'Rejeter';
                submitBtn.className = 'btn btn-danger';
            }

            modal.show();
        }

        // Debug: Vérifier que Bootstrap est chargé
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof bootstrap === 'undefined') {
                console.error('Bootstrap JavaScript n\'est pas chargé !');
            } else {
                console.log('Bootstrap chargé avec succès');
            }
        });
    </script>
@endsection
