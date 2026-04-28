<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ActionPlan;

class ActionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $actionPlans = [
            [
                'title' => 'Programme de Tutorat Académique',
                'description' => 'Mise en place d\'un système de tutorat entre étudiants avancés et nouveaux pour améliorer la réussite académique. Les tuteurs bénévoles aideront leurs camarades dans les matières difficiles.',
                'start_date' => '2024-01-15',
                'end_date' => '2024-06-30',
                'status' => 'en_cours',
            ],
            [
                'title' => 'Journée Culturelle Mohoroise',
                'description' => 'Organisation d\'une journée célébrant la culture mohoroise avec des danses traditionnelles, de la musique, et des plats typiques pour promouvoir notre patrimoine.',
                'start_date' => '2024-02-20',
                'end_date' => '2024-02-20',
                'status' => 'en_cours',
            ],
            [
                'title' => 'Atelier de Recherche d\'Emploi',
                'description' => 'Séances de formation sur la rédaction de CV, les techniques d\'entretien, et la recherche de stages pour préparer les étudiants au marché du travail.',
                'start_date' => '2024-03-10',
                'end_date' => '2024-03-15',
                'status' => 'planifie',
            ],
            [
                'title' => 'Campaigne de Sensibilisation COVID-19',
                'description' => 'Distribution de masques et de gel hydroalcoolique dans les campus universitaires, avec des sessions d\'information sur les mesures barrières.',
                'start_date' => '2024-01-05',
                'end_date' => '2024-01-31',
                'status' => 'termine',
            ],
            [
                'title' => 'Tournoi Sportif Inter-Universitaire',
                'description' => 'Organisation de compétitions de football et de basketball entre différentes universités pour renforcer les liens et promouvoir le sport.',
                'start_date' => '2024-04-01',
                'end_date' => '2024-04-07',
                'status' => 'planifie',
            ],
            [
                'title' => 'Programme de Bourses d\'Excellence',
                'description' => 'Mise en place d\'un fonds d\'aide pour les étudiants méritants rencontrant des difficultés financières, avec des critères basés sur l\'excellence académique.',
                'start_date' => '2024-02-01',
                'end_date' => '2024-12-31',
                'status' => 'en_cours',
            ],
            [
                'title' => 'Forum sur l\'Entrepreneuriat Étudiant',
                'description' => 'Conférences avec des entrepreneurs jeunes et des ateliers sur la création d\'entreprise pour inspirer les étudiants à lancer leurs propres projets.',
                'start_date' => '2024-05-20',
                'end_date' => '2024-05-22',
                'status' => 'planifie',
            ],
            [
                'title' => 'Opération Nettoyage Campus',
                'description' => 'Journée de volontariat pour nettoyer et embellir les espaces communs des universités, en partenariat avec les administrations universitaires.',
                'start_date' => '2024-03-25',
                'end_date' => '2024-03-25',
                'status' => 'en_cours',
            ],
            [
                'title' => 'Programme de Mentorat Professionnel',
                'description' => 'Connexion des étudiants avec des professionnels dans leurs domaines d\'étude pour des conseils de carrière et des opportunités de stage.',
                'start_date' => '2024-01-10',
                'end_date' => '2024-07-31',
                'status' => 'en_cours',
            ],
            [
                'title' => 'Gala de Remise des Prix Académiques',
                'description' => 'Cérémonie annuelle pour récompenser les meilleurs étudiants dans différentes catégories et célébrer l\'excellence académique.',
                'start_date' => '2024-06-15',
                'end_date' => '2024-06-15',
                'status' => 'planifie',
            ],
        ];

        foreach ($actionPlans as $plan) {
            ActionPlan::create($plan);
        }
    }
}
