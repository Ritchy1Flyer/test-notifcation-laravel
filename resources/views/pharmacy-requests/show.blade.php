@extends('layouts.app')

@section('title', 'Détails de la Demande - ' . $pharmacyRequest->request_number)

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            Demande de pharmacie
                        </div>
                        <h2 class="page-title">
                            Détails de la demande {{ $pharmacyRequest->request_number }}
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('pharmacy-requests-users.index') }}" class="btn btn-outline-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l14 0" />
                                    <path d="M5 12l6 6" />
                                    <path d="M5 12l6 -6" />
                                </svg>
                                Retour à mes demandes
                            </a>

                            @if ($pharmacyRequest->medications->where('status', 'approved')->count() > 0)
                                <a href="{{ route('pharmacy-requests-users.download-approved', $pharmacyRequest) }}"
                                    class="btn btn-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                        <path d="M7 11l5 5l5 -5" />
                                        <path d="M12 4l0 12" />
                                    </svg>
                                    Télécharger les approuvés
                                </a>
                            @endif

                            @if ($pharmacyRequest->prescription_file)
                                <div class="dropdown">
                                    <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                        Ordonnance
                                    </button>
                                    <div class="dropdown-menu">
                                        <a href="{{ Storage::disk('public')->url($pharmacyRequest->prescription_file) }}"
                                            target="_blank" class="dropdown-item">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16"
                                                height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                <path
                                                    d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                            </svg>
                                            Voir l'ordonnance
                                        </a>
                                        <a href="{{ route('pharmacy-requests-users.download-approved', $pharmacyRequest) }}"
                                            class="dropdown-item">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16"
                                                height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                                <path d="M7 11l5 5l5 -5" />
                                                <path d="M12 4l0 12" />
                                            </svg>
                                            Télécharger l'ordonnance
                                        </a>
                                    </div>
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

                @if (session('error'))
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
                            <div>{{ session('error') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <div class="row row-deck row-cards">
                    <!-- Informations générales -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations générales</h3>
                            </div>
                            <div class="card-body">
                                @if ($pharmacyRequest->user)
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="avatar bg-primary text-white">
                                            {{ substr($pharmacyRequest->user->name, 0, 2) }}
                                        </span>
                                        <div class="ms-3">
                                            <div class="fw-bold">{{ $pharmacyRequest->user->name }}</div>
                                            <div class="text-muted">{{ $pharmacyRequest->user->email }}</div>
                                        </div>
                                    </div>
                                @endif
                                <div class="mb-2">
                                    <strong>Numéro de demande :</strong>
                                    {{ $pharmacyRequest->request_number }}
                                </div>
                                <div class="mb-2">
                                    <strong>Date de création :</strong>
                                    {{-- {{ $pharmacyRequest->created_at->format('d/m/Y à H:i') }} --}}
                                </div>
                                <div class="mb-2">
                                    <strong>Statut :</strong>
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
                                <div class="mb-2">
                                    <strong>Montant estimé :</strong>
                                    <span
                                        class="text-primary fw-bold">{{ number_format($pharmacyRequest->estimated_amount, 0, ',', ' ') }}
                                        FCFA</span>
                                </div>
                                @if ($pharmacyRequest->validated_at)
                                    <div class="mb-2">
                                        <strong>Validé le :</strong>
                                        {{-- {{ $pharmacyRequest->validated_at->format('d/m/Y à H:i') }} --}}
                                    </div>
                                @endif
                                @if ($pharmacyRequest->validator)
                                    <div class="mb-2">
                                        <strong>Validé par :</strong>
                                        {{ $pharmacyRequest->validator->name }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Informations médicales -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h3 class="card-title">Informations médicales</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Raison médicale :</strong>
                                    <div class="mt-1">{{ $pharmacyRequest->medical_reason }}</div>
                                </div>
                                @if ($pharmacyRequest->doctor_name)
                                    <div class="mb-3">
                                        <strong>Médecin prescripteur :</strong>
                                        <div class="mt-1">{{ $pharmacyRequest->doctor_name }}</div>
                                    </div>
                                @endif
                                @if ($pharmacyRequest->prescription_file)
                                    <div class="mb-3">
                                        <strong>Ordonnance :</strong>
                                        <div class="mt-1">
                                            <span class="badge bg-success">Fichier joint</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Détails des médicaments -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    Médicaments demandés
                                    <span
                                        class="badge bg-secondary ms-2">{{ $pharmacyRequest->medications->count() }}</span>
                                    @if ($pharmacyRequest->medications->where('status', 'approved')->count() > 0)
                                        <span
                                            class="badge bg-success ms-1">{{ $pharmacyRequest->medications->where('status', 'approved')->count() }}
                                            approuvés</span>
                                    @endif
                                </h3>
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
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($pharmacyRequest->medications as $requestMedication)
                                                <tr
                                                    class="{{ $requestMedication->status === 'approved' ? 'table-success' : ($requestMedication->status === 'rejected' ? 'table-danger' : '') }}">
                                                    <td>
                                                        @if ($requestMedication->medication)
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
                                                        @else
                                                            <span class="text-muted">Médicament non disponible</span>
                                                        @endif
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
                                                        @if ($requestMedication->medication)
                                                            {{ number_format($requestMedication->medication->price, 0, ',', ' ') }}
                                                            FCFA
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($requestMedication->medication)
                                                            <strong>{{ number_format($requestMedication->medication->price * ($requestMedication->quantity_approved ?? $requestMedication->quantity_requested), 0, ',', ' ') }}
                                                                FCFA</strong>
                                                        @else
                                                            -
                                                        @endif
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
                                                        @if ($requestMedication->notes)
                                                            <br><small
                                                                class="text-muted">{{ $requestMedication->notes }}</small>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center py-4">
                                                            <div class="empty">
                                                                <div class="empty-icon">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                        width="24" height="24" viewBox="0 0 24 24"
                                                                        stroke-width="2" stroke="currentColor" fill="none"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path stroke="none" d="M0 0h24v24H0z"
                                                                            fill="none" />
                                                                        <circle cx="12" cy="12" r="9" />
                                                                        <path d="m9 12 2 2 4-4" />
                                                                    </svg>
                                                                </div>
                                                                <p class="empty-title">Aucun médicament</p>
                                                                <p class="empty-subtitle text-muted">
                                                                    Cette demande ne contient aucun médicament.
                                                                </p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @if ($pharmacyRequest->medications->count() > 0)
                                    <div class="card-footer">
                                        <div class="row">
                                            <div class="col-auto">
                                                <strong>Total des articles :</strong>
                                                <span
                                                    class="badge bg-primary">{{ $pharmacyRequest->medications->sum('quantity_requested') }}</span>
                                            </div>
                                            <div class="col-auto">
                                                <strong>Articles approuvés :</strong>
                                                <span
                                                    class="badge bg-success">{{ $pharmacyRequest->medications->sum('quantity_approved') }}</span>
                                            </div>
                                            <div class="col-auto ms-auto">
                                                <strong>Montant total :</strong>
                                                <span
                                                    class="text-primary h5">{{ number_format($pharmacyRequest->estimated_amount, 0, ',', ' ') }}
                                                    FCFA</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Historique des actions -->
                            @if ($pharmacyRequest->status !== 'pending')
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h3 class="card-title">Historique</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-sm-3"><strong>Statut actuel :</strong></div>
                                            <div class="col-sm-9">
                                                @switch($pharmacyRequest->status)
                                                    @case('approved')
                                                        <span class="badge bg-success">Demande approuvée</span>
                                                    @break

                                                    @case('rejected')
                                                        <span class="badge bg-danger">Demande rejetée</span>
                                                    @break

                                                    @case('partial')
                                                        <span class="badge bg-info">Demande partiellement approuvée</span>
                                                    @break
                                                @endswitch
                                            </div>
                                        </div>
                                        @if ($pharmacyRequest->validated_at)
                                            <div class="row mb-3">
                                                <div class="col-sm-3"><strong>Date de traitement :</strong></div>
                                                <div class="col-sm-9">
                                                    {{ $pharmacyRequest->validated_at->format('d/m/Y à H:i') }}</div>
                                            </div>
                                        @endif
                                        @if ($pharmacyRequest->validator)
                                            <div class="row mb-3">
                                                <div class="col-sm-3"><strong>Traité par :</strong></div>
                                                <div class="col-sm-9">{{ $pharmacyRequest->validator->name }}</div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
