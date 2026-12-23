<?php

namespace Database\Seeders;

use App\Models\DemandeSeance;
use App\Models\Matiere;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $student = config('demo.student');
        $admin = config('demo.admin');
        if (! app()->environment(['local', 'testing']) || ! is_string($student) || ! is_string($admin)
            || strlen($student) < 16 || strlen($admin) < 16 || $student === $admin) {
            throw new RuntimeException('Use a local environment and distinct demo passwords of at least 16 characters.');
        }

        DB::transaction(function () use ($student, $admin) {
            if (User::exists() || Matiere::exists()) {
                throw new RuntimeException('Demo data requires an empty database.');
            }

            $students = [];
            foreach (['Lina', 'Sami', 'Maya', 'Noé', 'Inès', 'Adam'] as $i => $prenom) {
                $students[] = User::create([
                    'prenom' => $prenom, 'name' => 'Démo', 'role' => 'etudiant',
                    'email' => ($i ? "peer$i" : 'student').'@example.test',
                    'password' => $i ? Str::random(48) : $student,
                ]);
            }
            User::create([
                'prenom' => 'Alex', 'name' => 'Démo', 'role' => 'admin',
                'email' => 'admin@example.test', 'password' => $admin,
            ]);

            $subjects = [
                ['Algorithmique', 'tronc_commun', 1, 'Graphes et parcours', 'Comparer les parcours en largeur et en profondeur sur un même graphe.'],
                ['Bases de données', 'GL', 2, 'Jointures SQL', 'Construire des requêtes sur plusieurs tables et interpréter les résultats.'],
                ['Probabilités', 'tronc_commun', 1, 'Loi de Bayes', 'Passer d’un arbre de probabilités au calcul des probabilités conditionnelles.'],
                ['Réseaux', '2SCL', 2, 'Adressage IPv4', 'Découper un réseau en sous-réseaux à partir de contraintes de taille.'],
                ['Génie logiciel', 'GL', 2, 'Modélisation UML', 'Traduire un cahier des charges en diagramme de classes.'],
                ['Apprentissage automatique', '2IA', 3, 'Régression linéaire', 'Ajuster un modèle et analyser les écarts de prédiction.'],
            ];
            foreach ($subjects as $i => [$nom, $filiere, $annee, $titre, $description]) {
                $subject = Matiere::create(['nom_matiere' => $nom, ...compact('filiere', 'annee', 'description')]);
                $students[$i]->seances()->create([
                    'matiere_id' => $subject->id, 'titre' => $titre, 'description' => $description,
                    'date_seance' => today()->addDays(2 + $i)->toDateString(),
                    'heure_seance' => $i % 2 ? '16:00' : '14:30', 'duree' => 90,
                    'lieu' => 'Salle B'.(12 + $i), 'statut' => 'active',
                ]);
            }

            foreach ([
                ['Arbres binaires', 'Comment retrouver la hauteur d’un arbre avec une fonction récursive ?', 'en_attente'],
                ['Normalisation SQL', 'Je souhaite revoir le passage de la deuxième à la troisième forme normale.', 'acceptee'],
                ['Variables aléatoires', 'Je cherche un exemple de calcul de variance pour une loi discrète.', 'en_attente'],
                ['Héritage en Java', 'Quand privilégier une interface à une classe abstraite ?', 'en_attente'],
                ['Matrices', 'Comment vérifier si une matrice est diagonalisable ?', 'en_attente'],
            ] as $i => [$sujet, $description, $status]) {
                $students[max(0, $i - 2)]->demandesSeances()->create([
                    'sujet' => $sujet, 'description' => $description,
                    'date_demande' => today()->subDays($i)->toDateString(), 'statut_demande' => $status,
                ]);
            }
        });
    }
}
