<?php

namespace Database\Seeders;

use App\Models\Medication;
use Illuminate\Database\Seeder;

class MedicationSeeder extends Seeder
{
    public function run()
    {
        $medications = [
            // Antalgiques/Anti-inflammatoires
            [
                'name' => 'Paracétamol',
                'generic_name' => 'Acétaminophène',
                'dosage' => '500mg',
                'form' => 'Comprimé',
                'description' => 'Antalgique et antipyrétique',
                'price' => 250.00,
                'stock_quantity' => 500,
                'category' => 'Antalgiques',
                'requires_prescription' => false,
                'manufacturer' => 'Pharma Plus'
            ],
            [
                'name' => 'Ibuprofène',
                'generic_name' => 'Ibuprofène',
                'dosage' => '400mg',
                'form' => 'Comprimé',
                'description' => 'Anti-inflammatoire non stéroïdien',
                'price' => 350.00,
                'stock_quantity' => 300,
                'category' => 'Anti-inflammatoires',
                'requires_prescription' => false,
                'manufacturer' => 'MediCorp'
            ],
            [
                'name' => 'Aspirine',
                'generic_name' => 'Acide acétylsalicylique',
                'dosage' => '500mg',
                'form' => 'Comprimé',
                'description' => 'Antalgique, antipyrétique et anti-inflammatoire',
                'price' => 200.00,
                'stock_quantity' => 400,
                'category' => 'Antalgiques',
                'requires_prescription' => false,
                'manufacturer' => 'Pharma Plus'
            ],

            // Antibiotiques
            [
                'name' => 'Amoxicilline',
                'generic_name' => 'Amoxicilline',
                'dosage' => '500mg',
                'form' => 'Gélule',
                'description' => 'Antibiotique à large spectre',
                'price' => 1200.00,
                'stock_quantity' => 150,
                'category' => 'Antibiotiques',
                'requires_prescription' => true,
                'manufacturer' => 'BioMed'
            ],
            [
                'name' => 'Azithromycine',
                'generic_name' => 'Azithromycine',
                'dosage' => '250mg',
                'form' => 'Comprimé',
                'description' => 'Antibiotique macrolide',
                'price' => 1800.00,
                'stock_quantity' => 100,
                'category' => 'Antibiotiques',
                'requires_prescription' => true,
                'manufacturer' => 'MediCorp'
            ],

            // Vitamines et Suppléments
            [
                'name' => 'Vitamine C',
                'generic_name' => 'Acide ascorbique',
                'dosage' => '1000mg',
                'form' => 'Comprimé effervescent',
                'description' => 'Supplément vitaminique',
                'price' => 800.00,
                'stock_quantity' => 200,
                'category' => 'Vitamines',
                'requires_prescription' => false,
                'manufacturer' => 'VitaHealth'
            ],
            [
                'name' => 'Complexe B',
                'generic_name' => 'Vitamines B',
                'dosage' => '50mg',
                'form' => 'Comprimé',
                'description' => 'Complexe de vitamines B',
                'price' => 1500.00,
                'stock_quantity' => 180,
                'category' => 'Vitamines',
                'requires_prescription' => false,
                'manufacturer' => 'VitaHealth'
            ],

            // Médicaments cardiovasculaires
            [
                'name' => 'Amlodipine',
                'generic_name' => 'Amlodipine',
                'dosage' => '5mg',
                'form' => 'Comprimé',
                'description' => 'Antihypertenseur',
                'price' => 2500.00,
                'stock_quantity' => 120,
                'category' => 'Cardiovasculaires',
                'requires_prescription' => true,
                'manufacturer' => 'CardioMed'
            ],

            // Médicaments digestifs
            [
                'name' => 'Oméprazole',
                'generic_name' => 'Oméprazole',
                'dosage' => '20mg',
                'form' => 'Gélule',
                'description' => 'Inhibiteur de la pompe à protons',
                'price' => 1800.00,
                'stock_quantity' => 90,
                'category' => 'Digestifs',
                'requires_prescription' => true,
                'manufacturer' => 'GastroMed'
            ],
            [
                'name' => 'Smecta',
                'generic_name' => 'Diosmectite',
                'dosage' => '3g',
                'form' => 'Poudre',
                'description' => 'Antidiarrhéique',
                'price' => 1200.00,
                'stock_quantity' => 150,
                'category' => 'Digestifs',
                'requires_prescription' => false,
                'manufacturer' => 'GastroMed'
            ],

            // Médicaments respiratoires
            [
                'name' => 'Ventoline',
                'generic_name' => 'Salbutamol',
                'dosage' => '100mcg',
                'form' => 'Inhalateur',
                'description' => 'Bronchodilatateur',
                'price' => 3500.00,
                'stock_quantity' => 50,
                'category' => 'Respiratoires',
                'requires_prescription' => true,
                'manufacturer' => 'RespiMed'
            ],

            // Médicaments en rupture de stock (pour tester)
            [
                'name' => 'Doliprane',
                'generic_name' => 'Paracétamol',
                'dosage' => '1000mg',
                'form' => 'Comprimé',
                'description' => 'Antalgique et antipyrétique forte dose',
                'price' => 400.00,
                'stock_quantity' => 0,
                'category' => 'Antalgiques',
                'requires_prescription' => false,
                'manufacturer' => 'Pharma Plus'
            ],

            // Stock faible (pour tester)
            [
                'name' => 'Cortisone',
                'generic_name' => 'Prednisolone',
                'dosage' => '20mg',
                'form' => 'Comprimé',
                'description' => 'Corticoïde anti-inflammatoire',
                'price' => 2200.00,
                'stock_quantity' => 5,
                'category' => 'Anti-inflammatoires',
                'requires_prescription' => true,
                'manufacturer' => 'CortiMed'
            ],
        ];

        foreach ($medications as $medication) {
            Medication::create($medication);
        }
    }
}
