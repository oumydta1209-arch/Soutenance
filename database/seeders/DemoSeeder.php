<?php

namespace Database\Seeders;

use App\Models\Favorite;
use App\Models\Message;
use App\Models\Pme;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Peuple la base avec des données de démonstration réalistes pour la soutenance.
     * Mot de passe commun à tous les comptes créés ici : "Demo1234"
     */
    public function run(): void
    {
        // ---------- Admin ----------
        $admin = User::firstOrCreate(
            ['email' => 'admin@senpme.com'],
            [
                'name' => 'Admin SenPME',
                'phone' => '770000001',
                'password' => Hash::make('Demo1234'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        // ---------- Clients ----------
        $clientsData = [
            ['name' => 'Aminata Fall', 'email' => 'aminata.fall@demo.com', 'phone' => '770000010'],
            ['name' => 'Moussa Ndiaye', 'email' => 'moussa.ndiaye@demo.com', 'phone' => '770000011'],
            ['name' => 'Fatou Sarr', 'email' => 'fatou.sarr@demo.com', 'phone' => '770000012'],
        ];

        $clients = collect($clientsData)->map(function ($data) {
            return User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'password' => Hash::make('Demo1234'),
                    'role' => 'client',
                    'status' => 'active',
                ]
            );
        });

        // ---------- PME ----------
        $pmesData = [
            [
                'company_name' => 'ElecPro Dakar', 'email' => 'elecpro.dakar@demo.com', 'sector' => 'Électricité', 'region' => 'Dakar',
                'ninea' => '0011223344', 'whatsapp' => '770000020', 'lat' => 14.6928, 'lng' => -17.4467,
                'description' => "Spécialiste en installation électrique domestique et industrielle depuis plus de 8 ans.",
                'years_experience' => 8, 'address' => 'Sacré-Cœur 3, Dakar', 'intervention_zone' => 'Dakar et banlieue',
                'status' => 'active',
                'services' => [
                    ['title' => 'Installation électrique complète', 'description' => 'Câblage, tableau électrique, mise aux normes.', 'price' => 150000],
                    ['title' => 'Dépannage électrique', 'description' => 'Intervention rapide en cas de panne.', 'price' => null],
                ],
            ],
            [
                'company_name' => 'AquaPlomb Services', 'email' => 'aquaplomb.services@demo.com', 'sector' => 'Plomberie', 'region' => 'Dakar',
                'ninea' => '0022334455', 'whatsapp' => '770000021', 'lat' => 14.7245, 'lng' => -17.4619,
                'description' => "Entreprise familiale de plomberie, intervention rapide 7j/7.",
                'years_experience' => 12, 'address' => 'Parcelles Assainies, Dakar', 'intervention_zone' => 'Dakar, Pikine, Guédiawaye',
                'status' => 'active',
                'services' => [
                    ['title' => 'Débouchage canalisation', 'description' => 'Débouchage rapide, matériel professionnel.', 'price' => 25000],
                    ['title' => 'Installation sanitaire', 'description' => 'Douche, WC, robinetterie.', 'price' => null],
                ],
            ],
            [
                'company_name' => 'TechRepair Thiès', 'email' => 'techrepair.thies@demo.com', 'sector' => 'Informatique', 'region' => 'Thiès',
                'ninea' => '0033445566', 'whatsapp' => '770000022', 'lat' => 14.7910, 'lng' => -16.9359,
                'description' => "Réparation d'ordinateurs et téléphones, vente de matériel informatique.",
                'years_experience' => 5, 'address' => 'Centre-ville, Thiès', 'intervention_zone' => 'Thiès',
                'status' => 'active',
                'services' => [
                    ['title' => 'Réparation PC/Laptop', 'description' => 'Diagnostic gratuit, réparation toutes marques.', 'price' => null],
                    ['title' => 'Vente ordinateurs reconditionnés', 'description' => 'Ordinateurs testés et garantis.', 'price' => 120000],
                ],
            ],
            [
                'company_name' => 'Chez Coumba Traiteur', 'email' => 'chez.coumba@demo.com', 'sector' => 'Traiteur', 'region' => 'Kaolack',
                'ninea' => '0044556677', 'whatsapp' => '770000023', 'lat' => 14.1652, 'lng' => -16.0726,
                'description' => "Traiteur événementiel pour mariages, baptêmes et cérémonies.",
                'years_experience' => 6, 'address' => 'Kaolack centre', 'intervention_zone' => 'Kaolack et environs',
                'status' => 'active',
                'services' => [
                    ['title' => 'Menu mariage (100 pers.)', 'description' => 'Menu complet traditionnel sénégalais.', 'price' => 500000],
                ],
            ],
            [
                'company_name' => 'Atelier Bijoux Ndeye', 'email' => 'atelier.bijoux.ndeye@demo.com', 'sector' => 'Bijouterie', 'region' => 'Saint-Louis',
                'ninea' => null, 'whatsapp' => '770000024', 'lat' => 16.0326, 'lng' => -16.4818,
                'description' => "Création artisanale de bijoux en or et argent.",
                'years_experience' => 3, 'address' => 'Île de Saint-Louis', 'intervention_zone' => null,
                'status' => 'pending', // en attente de validation, pour la démo admin
                'services' => [
                    ['title' => 'Bijoux sur mesure', 'description' => 'Création personnalisée selon vos envies.', 'price' => null],
                ],
            ],
        ];

        $pmes = collect();

        foreach ($pmesData as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['company_name'],
                    'phone' => $data['whatsapp'],
                    'password' => Hash::make('Demo1234'),
                    'role' => 'pme',
                    'status' => $data['status'],
                ]
            );

            $pme = Pme::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'company_name' => $data['company_name'],
                    'sector' => $data['sector'],
                    'region' => $data['region'],
                    'ninea' => $data['ninea'],
                    'whatsapp' => $data['whatsapp'],
                    'description' => $data['description'],
                    'years_experience' => $data['years_experience'],
                    'address' => $data['address'],
                    'intervention_zone' => $data['intervention_zone'],
                    'lat' => $data['lat'],
                    'lng' => $data['lng'],
                ]
            );

            foreach ($data['services'] as $serviceData) {
                Service::firstOrCreate(
                    ['pme_id' => $pme->id, 'title' => $serviceData['title']],
                    ['description' => $serviceData['description'], 'price' => $serviceData['price']]
                );
            }

            $pmes->push($pme);
        }

        // ---------- Avis (uniquement sur les PME actives) ----------
        $activesPmes = $pmes->filter(fn ($pme) => $pme->user->status === 'active');

        $reviewsSamples = [
            ['rating' => 5, 'comment' => 'Travail impeccable, je recommande vivement !', 'reply' => 'Merci beaucoup pour votre confiance !'],
            ['rating' => 4, 'comment' => 'Bon service, un peu en retard sur le rendez-vous.', 'reply' => null],
            ['rating' => 5, 'comment' => 'Très professionnel et rapide.', 'reply' => 'Ravis que le service vous ait plu !'],
        ];

        foreach ($activesPmes as $index => $pme) {
            foreach ($clients->take(2) as $clientIndex => $client) {
                $sample = $reviewsSamples[($index + $clientIndex) % count($reviewsSamples)];
                Review::firstOrCreate(
                    ['client_id' => $client->id, 'pme_id' => $pme->id],
                    ['rating' => $sample['rating'], 'comment' => $sample['comment'], 'reply' => $sample['reply']]
                );
            }
        }

        // ---------- Favoris ----------
        Favorite::firstOrCreate(['client_id' => $clients[0]->id, 'pme_id' => $activesPmes->first()->id]);
        if ($activesPmes->count() > 1) {
            Favorite::firstOrCreate(['client_id' => $clients[0]->id, 'pme_id' => $activesPmes->values()[1]->id]);
        }

        // ---------- Visites (historique "PME consultées") ----------
        foreach ($activesPmes as $pme) {
            Visit::firstOrCreate(
                ['client_id' => $clients[0]->id, 'pme_id' => $pme->id],
                ['visited_at' => now()->subDays(rand(0, 5))]
            );
        }

        // ---------- Messages ----------
        Message::firstOrCreate([
            'sender_id' => $clients[0]->id,
            'receiver_id' => $activesPmes->first()->user_id,
            'content' => 'Bonjour, êtes-vous disponible cette semaine pour un devis ?',
        ]);
        Message::firstOrCreate([
            'sender_id' => $activesPmes->first()->user_id,
            'receiver_id' => $clients[0]->id,
            'content' => 'Bonjour, oui je suis disponible dès demain matin.',
        ]);

        $this->command->info('✅ Données de démonstration créées avec succès.');
        $this->command->info('   Mot de passe commun : Demo1234');
        $this->command->info('   Admin : admin@senpme.com');
        $this->command->info('   Clients : aminata.fall@demo.com, moussa.ndiaye@demo.com, fatou.sarr@demo.com');
        $this->command->info('   PME : elecpro.dakar@demo.com, aquaplomb.services@demo.com, techrepair.thies@demo.com, ...');
    }
}
