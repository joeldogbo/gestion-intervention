<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Agence;
use App\Models\Ticket;
use App\Models\Intervention;
use App\Models\Suivi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder principal - Données de démonstration Moov Africa ITSM.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Agences ----
        $agences = [
            ['nom' => 'Agence Abidjan Plateau',  'adresse' => 'Av. Botreau Roussel',     'ville' => 'Abidjan'],
            ['nom' => 'Agence Abobo',             'adresse' => 'Quartier Sagbé',          'ville' => 'Abidjan'],
            ['nom' => 'Agence Cocody',            'adresse' => 'Rue des Jardins',         'ville' => 'Abidjan'],
            ['nom' => 'Agence Bouaké Centre',     'adresse' => 'Av. République',          'ville' => 'Bouaké'],
            ['nom' => 'Agence Yamoussoukro',      'adresse' => 'Bd du 7 Décembre',        'ville' => 'Yamoussoukro'],
            ['nom' => 'Agence San Pedro',         'adresse' => 'Quartier Balmer',         'ville' => 'San Pedro'],
        ];

        foreach ($agences as $data) {
            Agence::create($data);
        }

        $agencePlateau = Agence::where('nom', 'Agence Abidjan Plateau')->first();
        $agenceBouake  = Agence::where('nom', 'Agence Bouaké Centre')->first();
        $agenceCocody  = Agence::where('nom', 'Agence Cocody')->first();

        // ---- Administrateur ----
        $admin = User::create([
            'name'      => 'Administrateur Système',
            'email'     => 'admin@moov-africa.ci',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'telephone' => '+225 07 00 00 00',
            'agence_id' => $agencePlateau->id,
        ]);

        // ---- Techniciens ----
        $tech1 = User::create([
            'name'      => 'Konan Yves',
            'email'     => 'yves.konan@moov-africa.ci',
            'password'  => Hash::make('password'),
            'role'      => 'technicien',
            'telephone' => '+225 07 11 22 33',
            'agence_id' => $agencePlateau->id,
        ]);

        $tech2 = User::create([
            'name'      => 'Bamba Seydou',
            'email'     => 'seydou.bamba@moov-africa.ci',
            'password'  => Hash::make('password'),
            'role'      => 'technicien',
            'telephone' => '+225 05 44 55 66',
            'agence_id' => $agenceBouake->id,
        ]);

        // ---- Clients ----
        $dem1 = User::create([
            'name'      => 'Kouassi Adjoua',
            'email'     => 'adjoua.kouassi@gmail.com',
            'password'  => Hash::make('password'),
            'role'      => 'client',
            'telephone' => '+225 07 77 88 99',
            'agence_id' => $agenceCocody->id,
        ]);

        $dem2 = User::create([
            'name'      => 'Traoré Mamadou',
            'email'     => 'mamadou.traore@gmail.com',
            'password'  => Hash::make('password'),
            'role'      => 'client',
            'agence_id' => $agenceBouake->id,
        ]);

        // ---- Tickets de démonstration ----
        $ticket1 = Ticket::create([
            'titre'         => 'Panne réseau total - Agence Cocody',
            'description'   => 'L\'agence de Cocody est complètement coupée du réseau depuis ce matin. Aucun service ne fonctionne.',
            'statut'        => 'en_cours',
            'priorite'      => 'critique',
            'client_id'  => $dem1->id,
            'technicien_id' => $tech1->id,
            'agence_id'     => $agenceCocody->id,
        ]);

        $ticket2 = Ticket::create([
            'titre'         => 'Lenteur connexion internet - Bouaké',
            'description'   => 'La connexion internet est très lente. Le débit descend à moins de 1 Mbps.',
            'statut'        => 'nouveau',
            'priorite'      => 'urgent',
            'client_id'  => $dem2->id,
            'technicien_id' => $tech2->id,
            'agence_id'     => $agenceBouake->id,
        ]);

        $ticket3 = Ticket::create([
            'titre'         => 'Problème de facturation client',
            'description'   => 'Plusieurs clients signalent des erreurs sur leur facture du mois dernier.',
            'statut'        => 'resolu',
            'priorite'      => 'moyen',
            'client_id'  => $dem1->id,
            'technicien_id' => $tech1->id,
            'agence_id'     => $agencePlateau->id,
            'resolu_le'     => now()->subDays(2),
        ]);

        // ---- Intervention de démonstration ----
        Intervention::create([
            'description'   => 'Diagnostic du réseau : identification du commutateur défectueux en salle serveur. Remplacement prévu.',
            'date_debut'    => now()->subHours(3),
            'date_fin'      => null,
            'rapport'       => null,
            'ticket_id'     => $ticket1->id,
            'technicien_id' => $tech1->id,
        ]);

        Intervention::create([
            'description'   => 'Vérification et reconfiguration des paramètres de facturation dans le système.',
            'date_debut'    => now()->subDays(3),
            'date_fin'      => now()->subDays(2),
            'rapport'       => 'Reconfiguration effectuée avec succès. Toutes les factures ont été corrigées.',
            'ticket_id'     => $ticket3->id,
            'technicien_id' => $tech1->id,
        ]);

        // ---- Suivis de démonstration ----
        Suivi::create([
            'contenu'   => 'Je confirme la panne. Elle a débuté vers 8h du matin.',
            'prive'     => false,
            'ticket_id' => $ticket1->id,
            'user_id'   => $dem1->id,
        ]);

        Suivi::create([
            'contenu'   => 'Technicien en route. ETA : 30 minutes.',
            'prive'     => false,
            'ticket_id' => $ticket1->id,
            'user_id'   => $tech1->id,
        ]);

        Suivi::create([
            'contenu'   => 'Note interne : commutateur modèle Cisco SG350 à remplacer. Stock disponible en entrepôt.',
            'prive'     => true,
            'ticket_id' => $ticket1->id,
            'user_id'   => $tech1->id,
        ]);

        $this->command->info('✅ Données de démonstration Moov Africa ITSM créées avec succès !');
        $this->command->info('');
        $this->command->info('Comptes de démonstration :');
        $this->command->info('  Admin      : admin@moov-africa.ci        | password');
        $this->command->info('  Technicien : yves.konan@moov-africa.ci   | password');
        $this->command->info('  Client  : adjoua.kouassi@gmail.com | password');
    }
}
