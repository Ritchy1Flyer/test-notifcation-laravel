# Système de Gestion des Bons de Pharmacie - Laravel

## 📋 Description du Projet

Créez un système complet de gestion des bons de pharmacie en Laravel avec les fonctionnalités suivantes :

### 🎯 Fonctionnalités Principales

#### Pour les Utilisateurs :

-   **Création de demandes** : Interface moderne pour sélectionner des médicaments avec accordéons par catégorie
-   **Recherche en temps réel** : Filtrage instantané des médicaments par nom ou code
-   **Sélection interactive** : Switches élégants avec contrôles de quantité (+/-)
-   **Résumé dynamique** : Calcul automatique des totaux en temps réel
-   **Upload d'ordonnances** : Support PDF, JPG, PNG avec validation
-   **Suivi des demandes** : Visualisation du statut et historique complet
-   **Notifications** : Emails automatiques pour chaque changement de statut

#### Pour les Administrateurs :

-   **Validation des demandes** : Interface d'approbation/rejet avec commentaires
-   **Gestion des médicaments** : CRUD complet avec import CSV
-   **Gestion du stock** : Mise à jour automatique lors des approbations
-   **Rapports** : Dashboard avec statistiques et graphiques
-   **Notifications** : Système d'alertes pour les nouvelles demandes

### 🏗️ Architecture Technique

#### Modèles de Base :

\`\`\`php
// User (utilisateurs)

-   id, name, email, is_admin, created_at, updated_at

// PharmacyRequest (demandes de pharmacie)

-   id, user_id, request_number, status, medical_reason, doctor_name
-   prescription_file, estimated_amount, validated_by, validated_at
-   created_at, updated_at

// Medication (médicaments)

-   id, name, generic_name, dosage, form, description, price
-   stock_quantity, manufacturer, category, requires_prescription
-   is_available, expiry_date, barcode, created_at, updated_at

// PharmacyRequestMedication (pivot table)

-   id, pharmacy_request_id, medication_id, quantity_requested
-   quantity_approved, status, notes, validated_by, validated_at
-   created_at, updated_at
    \`\`\`

#### Contrôleurs Requis :

1. **PharmacyRequestController** : CRUD des demandes utilisateur
2. **PharmacyRequestMedicationController** : Gestion individuelle des médicaments
3. **Admin/PharmacyRequestController** : Validation administrative
4. **Admin/MedicationController** : Gestion des médicaments + import CSV
5. **Admin/UserController** : Gestion des utilisateurs
6. **DashboardController** : Tableaux de bord

#### Notifications :

1. **MedicationApproved** : Médicament approuvé
2. **MedicationRejected** : Médicament refusé
3. **MedicationQuantityUpdated** : Quantité modifiée
4. **PharmacyRequestStatusChanged** : Changement de statut global

### 🎨 Interface Utilisateur (Tabler Design)

#### Page de Création de Demande :

-   **Layout en 2 colonnes** : Sélection à gauche, résumé à droite
-   **Accordéons par catégorie** : Organisation claire des médicaments
-   **Recherche instantanée** : Barre de recherche avec filtrage en temps réel
-   **Switches de sélection** : Interface moderne pour choisir les médicaments
-   **Contrôles de quantité** : Boutons +/- avec validation du stock
-   **Résumé sticky** : Panier fixe avec totaux en temps réel
-   **Validation avancée** : Contrôles côté client et serveur

#### Page de Détails de Demande :

-   **Informations générales** : Statut, dates, montants
-   **Tableau des médicaments** : Quantités demandées/approuvées, statuts individuels
-   **Actions contextuelles** : Modification/suppression selon le statut
-   **Téléchargement d'ordonnance** : Lien sécurisé vers le fichier

#### Interface Administrateur :

-   **Dashboard avec métriques** : Cartes statistiques colorées
-   **Liste des demandes** : Filtres, recherche, pagination
-   **Validation en lot** : Approbation/rejet multiple
-   **Gestion du stock** : Alertes de rupture, historique
-   **Import CSV** : Interface avec template et validation

### 🔧 Fonctionnalités Techniques

#### Sécurité :

-   **Middleware d'authentification** sur toutes les routes
-   **Vérification des permissions** : Utilisateurs vs Administrateurs
-   **Validation des fichiers** : Types MIME, taille maximale
-   **Protection CSRF** sur tous les formulaires
-   **Autorisation par ressource** : Chaque utilisateur ne voit que ses demandes

#### Performance :

-   **Eager Loading** : Relations préchargées pour éviter N+1
-   **Pagination** : Limitation des résultats avec navigation
-   **Indexation DB** : Index sur les colonnes fréquemment recherchées
-   **Mise en cache** : Cache des requêtes lourdes
-   **Queues** : Notifications asynchrones

#### Gestion des Données :

-   **Transactions atomiques** : Cohérence des données garantie
-   **Soft deletes** : Suppression logique pour l'audit
-   **Timestamps automatiques** : Traçabilité complète
-   **Validation robuste** : Règles métier strictes
-   **Seeders et Factories** : Données de test automatisées

### 📊 Workflow Complet

1. **Utilisateur crée une demande** :

    - Sélectionne des médicaments par catégorie
    - Spécifie les quantités avec contrôles visuels
    - Ajoute une raison médicale et optionnellement une ordonnance
    - Soumet la demande avec numéro auto-généré (REQ-2024-000001)

2. **Système traite la demande** :

    - Calcule automatiquement le montant total
    - Vérifie la disponibilité du stock
    - Envoie une notification de confirmation
    - Met le statut à "pending"

3. **Administrateur valide** :

    - Consulte la demande avec tous les détails
    - Approuve/rejette chaque médicament individuellement
    - Peut modifier les quantités (approbation partielle)
    - Ajoute des commentaires si nécessaire

4. **Système met à jour** :
    - Décrémente automatiquement le stock si approuvé
    - Calcule le nouveau statut global de la demande
    - Envoie des notifications spécifiques par médicament
    - Met à jour l'historique complet

### 🎯 Spécifications d'Interface

#### Couleurs et Design :

-   **Framework** : Tabler (Bootstrap-based)
-   **Couleurs principales** : Bleu (#0054a6), Vert (#28a745), Rouge (#dc3545)
-   **Badges de statut** : Warning (pending), Success (approved), Danger (rejected), Info (partial)
-   **Icons** : Lucide React ou Tabler Icons
-   **Responsive** : Mobile-first avec breakpoints Bootstrap

#### Interactions JavaScript :

-   **Recherche en temps réel** : Filtrage sans rechargement
-   **Calculs dynamiques** : Totaux mis à jour instantanément
-   **Validation côté client** : Feedback immédiat
-   **Accordéons intelligents** : Ouverture automatique lors de la recherche
-   **Confirmations** : Modales pour les actions destructives

### 📝 Routes Principales

\`\`\`php
// Routes utilisateur
Route::resource('pharmacy-requests', PharmacyRequestController::class);
Route::get('pharmacy-requests/{pharmacyRequest}/download-prescription',
[PharmacyRequestController::class, 'downloadPrescription'])
->name('pharmacy-requests.download-prescription');

// Routes administrateur
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
Route::resource('pharmacy-requests', Admin\PharmacyRequestController::class);
Route::resource('medications', Admin\MedicationController::class);
Route::get('medications-import', [Admin\MedicationController::class, 'import'])
->name('medications.import');
Route::post('medications-import', [Admin\MedicationController::class, 'processImport'])
->name('medications.process-import');

    // Gestion des médicaments dans les demandes
    Route::put('pharmacy-requests/{pharmacyRequest}/medications/{medication}',
        [PharmacyRequestMedicationController::class, 'update'])
        ->name('pharmacy-request-medications.update');
    Route::put('pharmacy-requests/{pharmacyRequest}/medications-bulk',
        [PharmacyRequestMedicationController::class, 'bulkUpdate'])
        ->name('pharmacy-request-medications.bulk-update');

});
\`\`\`

### 🚀 Déploiement et Configuration

#### Variables d'environnement :

\`\`\`env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password

QUEUE_CONNECTION=database
\`\`\`

#### Commandes d'installation :

\`\`\`bash
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan queue:work
\`\`\`

### 📈 Métriques et Rapports

#### Dashboard Administrateur :

-   **Demandes par statut** : Graphiques en secteurs
-   **Évolution mensuelle** : Courbes de tendance
-   **Top médicaments** : Classement par demandes
-   **Alertes stock** : Liste des ruptures imminentes
-   **Performance** : Temps de traitement moyen

#### Exports disponibles :

-   **PDF des bons approuvés** : Format imprimable
-   **Excel des statistiques** : Données brutes
-   **CSV des médicaments** : Template d'import/export

Ce système offre une solution complète, moderne et sécurisée pour la gestion des bons de pharmacie avec une expérience utilisateur optimale et des outils d'administration puissants.
