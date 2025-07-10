@extends('layouts.app')

@section('title', 'Modifier la demande ' . $pharmacyRequest->request_number)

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
                            Modifier {{ $pharmacyRequest->request_number }}
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('pharmacy-requests.show', $pharmacyRequest) }}" class="btn">
                                Annuler
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M10.29 3.86l-1.82 -1.82a2 2 0 0 0 -2.83 0l-8.24 8.24a2 2 0 0 0 0 2.83l1.82 1.82" />
                                    <path d="M12 5l7 7l-7 7" />
                                </svg>
                            </div>
                            <div>{{ session('error') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <form action="{{ route('pharmacy-requests.update', $pharmacyRequest) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row row-cards">
                        <!-- Informations générales -->
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Informations générales</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label required">Raison médicale</label>
                                                <textarea name="medical_reason" class="form-control @error('medical_reason') is-invalid @enderror" rows="4"
                                                    placeholder="Décrivez la raison médicale de votre demande..." required>{{ old('medical_reason', $pharmacyRequest->medical_reason) }}</textarea>
                                                @error('medical_reason')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Médecin prescripteur</label>
                                                <input type="text" name="doctor_name"
                                                    class="form-control @error('doctor_name') is-invalid @enderror"
                                                    value="{{ old('doctor_name', $pharmacyRequest->doctor_name) }}"
                                                    placeholder="Nom du médecin (optionnel)">
                                                @error('doctor_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Ordonnance</label>
                                                <input type="file" name="prescription_file"
                                                    class="form-control @error('prescription_file') is-invalid @enderror"
                                                    accept=".pdf,.jpg,.jpeg,.png">
                                                @if ($pharmacyRequest->prescription_file)
                                                    <div class="form-hint">
                                                        Fichier actuel :
                                                        <a href="{{ route('pharmacy-requests.download-prescription', $pharmacyRequest) }}"
                                                            target="_blank">
                                                            Télécharger
                                                        </a>
                                                    </div>
                                                @endif
                                                @error('prescription_file')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Résumé -->
                        <div class="col-md-4">
                            <div class="card sticky-top">
                                <div class="card-header">
                                    <h3 class="card-title">Résumé</h3>
                                </div>
                                <div class="card-body">
                                    <div id="summary">
                                        <div class="text-muted mb-2">Aucun médicament sélectionné</div>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <strong>Total estimé :</strong>
                                        <strong id="total-amount">0,00 €</strong>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M5 12l5 5l10 -10" />
                                        </svg>
                                        Mettre à jour la demande
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Sélection des médicaments -->
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Sélection des médicaments</h3>
                                    <div class="card-actions">
                                        <input type="text" id="search-medications" class="form-control"
                                            placeholder="Rechercher un médicament...">
                                    </div>
                                </div>
                                <div class="card-body">
                                    @if ($medications->isEmpty())
                                        <div class="empty">
                                            <div class="empty-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                                                    <path d="M8 12h8" />
                                                    <path d="M12 8v8" />
                                                </svg>
                                            </div>
                                            <p class="empty-title">Aucun médicament disponible</p>
                                            <p class="empty-subtitle text-muted">
                                                Il n'y a actuellement aucun médicament disponible dans le système.
                                            </p>
                                        </div>
                                    @else
                                        <div class="accordion" id="medications-accordion">
                                            @foreach ($medications as $category => $categoryMedications)
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header" id="heading-{{ Str::slug($category) }}">
                                                        <button class="accordion-button collapsed" type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#collapse-{{ Str::slug($category) }}"
                                                            aria-expanded="false">
                                                            <strong>{{ $category }}</strong>
                                                            <span
                                                                class="badge bg-blue ms-2">{{ $categoryMedications->count() }}</span>
                                                        </button>
                                                    </h2>
                                                    <div id="collapse-{{ Str::slug($category) }}"
                                                        class="accordion-collapse collapse"
                                                        data-bs-parent="#medications-accordion">
                                                        <div class="accordion-body">
                                                            <div class="row">
                                                                @foreach ($categoryMedications as $medication)
                                                                    @php
                                                                        $isSelected = $pharmacyRequest->medications->contains(
                                                                            $medication->id,
                                                                        );
                                                                        $currentQuantity = $isSelected
                                                                            ? $pharmacyRequest->medications
                                                                                ->where('id', $medication->id)
                                                                                ->first()->pivot->quantity_requested
                                                                            : 1;
                                                                    @endphp
                                                                    <div class="col-md-6 mb-3">
                                                                        <div class="card medication-card"
                                                                            data-medication-id="{{ $medication->id }}"
                                                                            data-medication-name="{{ strtolower($medication->name) }}"
                                                                            data-medication-category="{{ strtolower($category) }}">
                                                                            <div class="card-body">
                                                                                <div class="d-flex align-items-start">
                                                                                    <div
                                                                                        class="form-check form-switch me-3">
                                                                                        <input
                                                                                            class="form-check-input medication-checkbox"
                                                                                            type="checkbox"
                                                                                            data-medication-id="{{ $medication->id }}"
                                                                                            data-medication-name="{{ $medication->name }}"
                                                                                            data-medication-price="{{ $medication->price }}"
                                                                                            {{ $isSelected ? 'checked' : '' }}>
                                                                                    </div>
                                                                                    <div class="flex-fill">
                                                                                        <h4 class="card-title mb-1">
                                                                                            {{ $medication->name }}</h4>
                                                                                        <p class="text-muted mb-2">
                                                                                            {{ $medication->description }}
                                                                                        </p>
                                                                                        <div class="row">
                                                                                            <div class="col-6">
                                                                                                <small
                                                                                                    class="text-muted">Prix
                                                                                                    unitaire</small>
                                                                                                <div><strong>{{ number_format($medication->price, 2) }}
                                                                                                        €</strong></div>
                                                                                            </div>
                                                                                            <div class="col-6">
                                                                                                <small
                                                                                                    class="text-muted">Stock</small>
                                                                                                <div>
                                                                                                    @if ($medication->stock_quantity > 10)
                                                                                                        <span
                                                                                                            class="badge bg-success">{{ $medication->stock_quantity }}</span>
                                                                                                    @elseif($medication->stock_quantity > 0)
                                                                                                        <span
                                                                                                            class="badge bg-warning">{{ $medication->stock_quantity }}</span>
                                                                                                    @else
                                                                                                        <span
                                                                                                            class="badge bg-danger">Rupture</span>
                                                                                                    @endif
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="quantity-controls mt-3"
                                                                                            style="{{ $isSelected ? '' : 'display: none;' }}">
                                                                                            <label
                                                                                                class="form-label">Quantité</label>
                                                                                            <div class="input-group">
                                                                                                <button
                                                                                                    class="btn btn-outline-secondary quantity-btn"
                                                                                                    type="button"
                                                                                                    data-action="decrease">-</button>
                                                                                                <input type="number"
                                                                                                    class="form-control text-center quantity-input"
                                                                                                    name="medications[{{ $medication->id }}][quantity]"
                                                                                                    value="{{ $currentQuantity }}"
                                                                                                    min="1"
                                                                                                    max="100">
                                                                                                <button
                                                                                                    class="btn btn-outline-secondary quantity-btn"
                                                                                                    type="button"
                                                                                                    data-action="increase">+</button>
                                                                                            </div>
                                                                                            <input type="hidden"
                                                                                                name="medications[{{ $medication->id }}][id]"
                                                                                                value="{{ $medication->id }}">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.medication-checkbox');
            const searchInput = document.getElementById('search-medications');
            const summary = document.getElementById('summary');
            const totalAmount = document.getElementById('total-amount');

            // Fonction pour mettre à jour le résumé
            function updateSummary() {
                const selectedMedications = [];
                let total = 0;

                checkboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        const card = checkbox.closest('.medication-card');
                        const quantityInput = card.querySelector('.quantity-input');
                        const quantity = parseInt(quantityInput.value) || 1;
                        const price = parseFloat(checkbox.dataset.medicationPrice);
                        const name = checkbox.dataset.medicationName;

                        selectedMedications.push({
                            name: name,
                            quantity: quantity,
                            price: price,
                            total: price * quantity
                        });

                        total += price * quantity;
                    }
                });

                if (selectedMedications.length === 0) {
                    summary.innerHTML = '<div class="text-muted mb-2">Aucun médicament sélectionné</div>';
                } else {
                    let summaryHtml = '';
                    selectedMedications.forEach(med => {
                        summaryHtml += `
                    <div class="d-flex justify-content-between mb-1">
                        <small>${med.name} (x${med.quantity})</small>
                        <small>${med.total.toFixed(2)} €</small>
                    </div>
                `;
                    });
                    summary.innerHTML = summaryHtml;
                }

                totalAmount.textContent = total.toFixed(2).replace('.', ',') + ' €';
            }

            // Gestion des checkboxes
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const card = this.closest('.medication-card');
                    const quantityControls = card.querySelector('.quantity-controls');
                    const quantityInput = card.querySelector('.quantity-input');

                    if (this.checked) {
                        quantityControls.style.display = 'block';
                        quantityInput.required = true;
                    } else {
                        quantityControls.style.display = 'none';
                        quantityInput.required = false;
                    }

                    updateSummary();
                });
            });

            // Gestion des boutons de quantité
            document.querySelectorAll('.quantity-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const input = this.parentNode.querySelector('.quantity-input');
                    const action = this.dataset.action;
                    let value = parseInt(input.value) || 1;

                    if (action === 'increase' && value < 100) {
                        value++;
                    } else if (action === 'decrease' && value > 1) {
                        value--;
                    }

                    input.value = value;
                    updateSummary();
                });
            });

            // Gestion des inputs de quantité
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('input', updateSummary);
            });

            // Fonction de recherche
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const medicationCards = document.querySelectorAll('.medication-card');

                medicationCards.forEach(card => {
                    const medicationName = card.dataset.medicationName;
                    const medicationCategory = card.dataset.medicationCategory;

                    if (medicationName.includes(searchTerm) || medicationCategory.includes(
                            searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Masquer/afficher les accordéons vides
                document.querySelectorAll('.accordion-item').forEach(accordionItem => {
                    const visibleCards = accordionItem.querySelectorAll(
                        '.medication-card[style="display: block"], .medication-card:not([style*="display: none"])'
                        );
                    if (visibleCards.length === 0) {
                        accordionItem.style.display = 'none';
                    } else {
                        accordionItem.style.display = 'block';
                    }
                });
            });

            // Initialiser le résumé
            updateSummary();
        });
    </script>
@endsection
