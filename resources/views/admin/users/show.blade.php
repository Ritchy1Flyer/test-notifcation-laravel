@extends('layouts.admin')

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            Utilisateur
                        </div>
                        <h2 class="page-title">{{ $user->name }}</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                    <path d="M16 5l3 3" />
                                </svg>
                                Modifier
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                                Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <div class="row row-deck row-cards">
                    <!-- Informations personnelles -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations personnelles</h3>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Nom :</strong></div>
                                    <div class="col-sm-9">{{ $user->name }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Email :</strong></div>
                                    <div class="col-sm-9">{{ $user->email }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Téléphone :</strong></div>
                                    <div class="col-sm-9">{{ $user->phone ?? 'Non renseigné' }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Adresse :</strong></div>
                                    <div class="col-sm-9">{{ $user->address ?? 'Non renseignée' }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Date de naissance :</strong></div>
                                    <div class="col-sm-9">
                                        {{ $user->birth_date ? $user->birth_date->format('d/m/Y') : 'Non renseignée' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations du compte -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations du compte</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Rôle</label>
                                    <div>
                                        <span class="badge bg-{{ $user->role === 'admin' ? 'red' : 'blue' }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Statut</label>
                                    <div>
                                        @if ($user->email_verified_at)
                                            <span class="badge bg-success">Vérifié</span>
                                        @else
                                            <span class="badge bg-warning">Non vérifié</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Inscription</label>
                                    <div>{{ $user->created_at->format('d/m/Y à H:i') }}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Dernière connexion</label>
                                    <div>
                                        {{ $user->last_login_at ? $user->last_login_at->format('d/m/Y à H:i') : 'Jamais' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Statistiques -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Statistiques</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-center">
                                            <div class="h1 m-0">{{ $user->pharmacyRequests()->count() }}</div>
                                            <div class="text-muted">Demandes</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center">
                                            <div class="h1 m-0">
                                                {{ $user->pharmacyRequests()->where('status', 'approved')->count() }}</div>
                                            <div class="text-muted">Approuvées</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Demandes récentes -->
                    @if ($user->pharmacyRequests()->count() > 0)
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Demandes récentes</h3>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-vcenter card-table">
                                        <thead>
                                            <tr>
                                                <th>N° Demande</th>
                                                <th>Date</th>
                                                <th>Statut</th>
                                                <th>Montant</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($user->pharmacyRequests()->latest()->limit(5)->get() as $request)
                                                <tr>
                                                    <td>{{ $request->request_number }}</td>
                                                    <td>{{ $request->created_at->format('d/m/Y') }}</td>
                                                    <td>{!! $request->status_badge !!}</td>
                                                    <td>
                                                        @if ($request->estimated_amount)
                                                            {{ number_format($request->estimated_amount, 2) }} €
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.pharmacy-requests.show', $request) }}"
                                                            class="btn btn-sm btn-outline-primary">
                                                            Voir
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
