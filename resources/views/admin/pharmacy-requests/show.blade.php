@extends('layouts.admin')

@section('title', 'Détails de la Demande - ' . $pharmacyRequest->request_number)

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            <a href="{{ route('admin.pharmacy-requests.index') }}">Demandes de pharmacie</a>
                        </div>
                        <h2 class="page-title">
                            {{ $pharmacyRequest->request_number }}
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            @if ($pharmacyRequest->prescription_file)
                                <a href="{{ Storage::disk('public')->url($pharmacyRequest->prescription_file) }}"
                                    target="_blank" class="btn btn-outline-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                        <path d="M9 9l1 0" />
                                        <path d="M9 13l6 0" />
                                        <path d="M9 17l6 0" />
                                    </svg>
                                    Voir l'ordonnance
                                </a>
                            @endif
                            @if ($pharmacyRequest->status === 'pending')
                                <button type="button" class="btn btn-success" id="approve-all-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M5 12l5 5l10 -10" />
                                    </svg>
                                    Approuver tout
                                </button>
                                <button type="button" class="btn btn-danger" id="reject-all-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                    Rejeter tout
                                </button>
                            @endif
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

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                                    <path d="M12 9v4" />
                                    <path d="M12 17h.01" />
                                </svg>
                            </div>
                            <div>
                                @foreach ($errors->all() as $error)
                                    {{ $error }}<br>
                                @endforeach
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <div class="row">
                    <!-- Informations générales -->
                    <div class="col-lg-4">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">Informations Générales</h3>
                            </div>
                            <div class="card-body">
                                <div class="datagrid">
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Numéro</div>
                                        <div class="datagrid-content">{{ $pharmacyRequest->request_number }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Statut</div>
                                        <div class="datagrid-content">
                                            @switch($pharmacyRequest->status)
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
                                        </div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Date de création</div>
                                        <div class="datagrid-content">
                                            {{ $pharmacyRequest->created_at->format('d/m/Y à H:i') }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Montant estimé</div>
                                        <div class="datagrid-content">
                                            <strong>{{ number_format($pharmacyRequest->estimated_amount, 0, ',', ' ') }}
                                                FCFA</strong>
                                        </div>
                                    </div>
                                    @if ($pharmacyRequest->validated_at)
                                        <div class="datagrid-item">
                                            <div class="datagrid-title">Validé le</div>
                                            <div class="datagrid-content">
                                                {{ $pharmacyRequest->validated_at->format('d/m/Y à H:i') }}</div>
                                        </div>
                                    @endif
                                    @if ($pharmacyRequest->validator)
                                        <div class="datagrid-item">
                                            <div class="datagrid-title">Validé par</div>
                                            <div class="datagrid-content">{{ $pharmacyRequest->validator->name }}</div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">Demandeur</h3>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <span class="avatar me-3">{{ substr($pharmacyRequest->user->name, 0, 2) }}</span>
                                    <div>
                                        <div class="font-weight-medium">{{ $pharmacyRequest->user->name }}</div>
                                        <div class="text-muted">{{ $pharmacyRequest->user->email }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations Médicales</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Raison médicale</label>
                                    <div class="form-control-plaintext">{{ $pharmacyRequest->medical_reason }}</div>
                                </div>
                                @if ($pharmacyRequest->doctor_name)
                                    <div class="mb-3">
                                        <label class="form-label">Médecin</label>
                                        <div class="form-control-plaintext">{{ $pharmacyRequest->doctor_name }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Liste des médicaments -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Médicaments Demandés</h3>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-vcenter">
                                        <thead>
                                            <tr>
                                                <th>Médicament</th>
                                                <th>Qté Demandée</th>
                                                <th>Qté Approuvée</th>
                                                <th>Prix Unitaire</th>
                                                <th>Sous-total</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($pharmacyRequest->medications as $requestMedication)
                                                <tr id="medication-row-{{ $requestMedication->id }}">
                                                    <td>
                                                        <div>
                                                            <strong>{{ $requestMedication->medication->name }}</strong>
                                                            @if ($requestMedication->medication->generic_name)
                                                                <br><small
                                                                    class="text-muted">{{ $requestMedication->medication->generic_name }}</small>
                                                            @endif
                                                            <br><small
                                                                class="text-muted">{{ $requestMedication->medication->dosage }}
                                                                - {{ $requestMedication->medication->form }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-secondary">{{ $requestMedication->quantity_requested }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-info">{{ $requestMedication->quantity_approved ?? 0 }}</span>
                                                    </td>
                                                    <td>
                                                        {{ number_format($requestMedication->medication->price, 0, ',', ' ') }}
                                                        FCFA
                                                    </td>
                                                    <td>
                                                        <strong>{{ number_format($requestMedication->medication->price * ($requestMedication->quantity_approved ?? $requestMedication->quantity_requested), 0, ',', ' ') }}
                                                            FCFA</strong>
                                                    </td>
                                                    <td>
                                                        @switch($requestMedication->status)
                                                            @case('pending')
                                                                <span class="badge bg-warning">En attente</span>
                                                            @break

                                                            @case('approved')
                                                                <span class="badge bg-success">Approuvé</span>
                                                            @break

                                                            @case('rejected')
                                                                <span class="badge bg-danger">Rejeté</span>
                                                            @break
                                                        @endswitch
                                                    </td>
                                                    <td>
                                                        @if ($requestMedication->status === 'pending')
                                                            <div class="btn-group" role="group">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success approve-btn"
                                                                    data-medication-id="{{ $requestMedication->medication->id }}"
                                                                    data-requested-quantity="{{ $requestMedication->quantity_requested }}"
                                                                    data-stock-quantity="{{ $requestMedication->medication->stock_quantity }}">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                        width="16" height="16" viewBox="0 0 24 24"
                                                                        stroke-width="2" stroke="currentColor"
                                                                        fill="none" stroke-linecap="round"
                                                                        stroke-linejoin="round">
                                                                        <path stroke="none" d="M0 0h24v24H0z"
                                                                            fill="none" />
                                                                        <path d="M5 12l5 5l10 -10" />
                                                                    </svg>
                                                                </button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger reject-btn"
                                                                    data-medication-id="{{ $requestMedication->medication->id }}">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                        width="16" height="16" viewBox="0 0 24 24"
                                                                        stroke-width="2" stroke="currentColor"
                                                                        fill="none" stroke-linecap="round"
                                                                        stroke-linejoin="round">
                                                                        <path stroke="none" d="M0 0h24v24H0z"
                                                                            fill="none" />
                                                                        <path d="M18 6l-12 12" />
                                                                        <path d="M6 6l12 12" />
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                        @else
                                                            <small class="text-muted">
                                                                @if ($requestMedication->validated_at)
                                                                    {{ $requestMedication->validated_at->format('d/m/Y H:i') }}
                                                                @endif
                                                            </small>
                                                        @endif
                                                        @if ($requestMedication->notes)
                                                            <br><small
                                                                class="text-muted">{{ $requestMedication->notes }}</small>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal d'approbation individuelle -->
    <div class="modal modal-blur fade" id="approve-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approuver le médicament</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="approve-form">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Quantité à approuver</label>
                            <input type="number" id="approve-quantity" class="form-control" min="1">
                            <small class="form-hint">Stock disponible: <span id="available-stock"></span></small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes (optionnel)</label>
                            <textarea id="approve-notes" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">Approuver</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de rejet individuel -->
    <div class="modal modal-blur fade" id="reject-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Rejeter le médicament</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="reject-form">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Raison du rejet</label>
                            <textarea id="reject-notes" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Rejeter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentMedicationId = null;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Gestion des boutons d'approbation
            document.querySelectorAll('.approve-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const medicationId = this.getAttribute('data-medication-id');
                    const requestedQuantity = this.getAttribute('data-requested-quantity');
                    const stockQuantity = this.getAttribute('data-stock-quantity');

                    approveMedication(medicationId, requestedQuantity, stockQuantity);
                });
            });

            // Gestion des boutons de rejet
            document.querySelectorAll('.reject-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const medicationId = this.getAttribute('data-medication-id');
                    rejectMedication(medicationId);
                });
            });

            // Bouton approuver tout
            const approveAllBtn = document.getElementById('approve-all-btn');
            if (approveAllBtn) {
                approveAllBtn.addEventListener('click', function() {
                    if (confirm('Êtes-vous sûr de vouloir approuver tous les médicaments ?')) {
                        approveAll();
                    }
                });
            }

            // Bouton rejeter tout
            const rejectAllBtn = document.getElementById('reject-all-btn');
            if (rejectAllBtn) {
                rejectAllBtn.addEventListener('click', function() {
                    if (confirm('Êtes-vous sûr de vouloir rejeter tous les médicaments ?')) {
                        rejectAll();
                    }
                });
            }

            function approveMedication(medicationId, requestedQuantity, stockQuantity) {
                currentMedicationId = medicationId;
                document.getElementById('approve-quantity').value = requestedQuantity;
                document.getElementById('approve-quantity').max = Math.min(requestedQuantity, stockQuantity);
                document.getElementById('available-stock').textContent = stockQuantity;
                document.getElementById('approve-notes').value = '';

                new bootstrap.Modal(document.getElementById('approve-modal')).show();
            }

            function rejectMedication(medicationId) {
                currentMedicationId = medicationId;
                document.getElementById('reject-notes').value = '';

                new bootstrap.Modal(document.getElementById('reject-modal')).show();
            }

            function approveAll() {
                // Logique pour approuver tous les médicaments
                const pendingMedications = document.querySelectorAll('.approve-btn');
                if (pendingMedications.length === 0) {
                    alert('Aucun médicament en attente d\'approbation');
                    return;
                }

                // Pour l'instant, on recharge la page
                // TODO: Implémenter l'approbation en masse
                location.reload();
            }

            function rejectAll() {
                // Logique pour rejeter tous les médicaments
                const pendingMedications = document.querySelectorAll('.reject-btn');
                if (pendingMedications.length === 0) {
                    alert('Aucun médicament en attente de rejet');
                    return;
                }

                // Pour l'instant, on recharge la page
                // TODO: Implémenter le rejet en masse
                location.reload();
            }

            // Gestion du formulaire d'approbation
            document.getElementById('approve-form').addEventListener('submit', function(e) {
                e.preventDefault();

                const quantity = document.getElementById('approve-quantity').value;
                const notes = document.getElementById('approve-notes').value;

                const url =
                    `{{ route('admin.pharmacy-requests.update-medication', [$pharmacyRequest, ':medicationId']) }}`
                    .replace(':medicationId', currentMedicationId);

                fetch(url, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            action: 'approve',
                            quantity_approved: quantity,
                            notes: notes
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Erreur: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Une erreur est survenue');
                    });

                bootstrap.Modal.getInstance(document.getElementById('approve-modal')).hide();
            });

            // Gestion du formulaire de rejet
            document.getElementById('reject-form').addEventListener('submit', function(e) {
                e.preventDefault();

                const notes = document.getElementById('reject-notes').value;

                const url =
                    `{{ route('admin.pharmacy-requests.update-medication', [$pharmacyRequest, ':medicationId']) }}`
                    .replace(':medicationId', currentMedicationId);

                fetch(url, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            action: 'reject',
                            notes: notes
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Erreur: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Une erreur est survenue');
                    });

                bootstrap.Modal.getInstance(document.getElementById('reject-modal')).hide();
            });
        });
    </script>
@endpush
