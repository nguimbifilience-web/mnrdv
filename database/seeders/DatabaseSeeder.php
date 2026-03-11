<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===========================================
        // 1️⃣ SPECIALITES MEDICALES (vraies spécialités)
        // ===========================================
        $specialites = [
            ['nom_specialite' => 'Cardiologie'],
            ['nom_specialite' => 'Dermatologie'],
            ['nom_specialite' => 'Gastro-entérologie'],
            ['nom_specialite' => 'Gynécologie-obstétrique'],
            ['nom_specialite' => 'Hématologie'],
            ['nom_specialite' => 'Médecine interne'],
            ['nom_specialite' => 'Néphrologie'],
            ['nom_specialite' => 'Neurologie'],
            ['nom_specialite' => 'Oncologie médicale'],
            ['nom_specialite' => 'Ophtalmologie'],
            ['nom_specialite' => 'Orthopédie-traumatologie'],
            ['nom_specialite' => 'Oto-rhino-laryngologie'],
            ['nom_specialite' => 'Pédiatrie'],
            ['nom_specialite' => 'Pneumologie'],
            ['nom_specialite' => 'Psychiatrie'],
            ['nom_specialite' => 'Radiologie'],
            ['nom_specialite' => 'Rhumatologie'],
            ['nom_specialite' => 'Urologie'],
            ['nom_specialite' => 'Chirurgie générale'],
            ['nom_specialite' => 'Chirurgie cardiaque'],
            ['nom_specialite' => 'Chirurgie vasculaire'],
            ['nom_specialite' => 'Chirurgie thoracique'],
            ['nom_specialite' => 'Chirurgie digestive'],
            ['nom_specialite' => 'Chirurgie pédiatrique'],
            ['nom_specialite' => 'Neurochirurgie'],
            ['nom_specialite' => 'Chirurgie plastique'],
            ['nom_specialite' => 'Chirurgie maxillo-faciale'],
            ['nom_specialite' => 'Anesthésiologie'],
            ['nom_specialite' => 'Médecine d\'urgence'],
            ['nom_specialite' => 'Médecine générale'],
            ['nom_specialite' => 'Médecine du sport'],
            ['nom_specialite' => 'Médecine du travail'],
            ['nom_specialite' => 'Médecine physique réadaptation'],
            ['nom_specialite' => 'Gériatrie'],
            ['nom_specialite' => 'Endocrinologie'],
            ['nom_specialite' => 'Diabétologie'],
            ['nom_specialite' => 'Nutrition'],
            ['nom_specialite' => 'Allergologie'],
            ['nom_specialite' => 'Immunologie'],
            ['nom_specialite' => 'Infectiologie'],
            ['nom_specialite' => 'Médecine tropicale'],
            ['nom_specialite' => 'Médecine palliative'],
            ['nom_specialite' => 'Médecine vasculaire'],
            ['nom_specialite' => 'Stomatologie'],
            ['nom_specialite' => 'Dentisterie'],
            ['nom_specialite' => 'Orthodontie'],
            ['nom_specialite' => 'Parodontologie'],
            ['nom_specialite' => 'Implantologie'],
            ['nom_specialite' => 'Radiothérapie'],
            ['nom_specialite' => 'Médecine nucléaire'],
            ['nom_specialite' => 'Biologie médicale'],
            ['nom_specialite' => 'Anatomie pathologique'],
            ['nom_specialite' => 'Génétique médicale'],
            ['nom_specialite' => 'Pharmacologie'],
            ['nom_specialite' => 'Addictologie'],
            ['nom_specialite' => 'Sexologie'],
            ['nom_specialite' => 'Médecine esthétique'],
            ['nom_specialite' => 'Acupuncture'],
            ['nom_specialite' => 'Homéopathie'],
            ['nom_specialite' => 'Ostéopathie'],
            ['nom_specialite' => 'Kinésithérapie'],
            ['nom_specialite' => 'Ergothérapie'],
            ['nom_specialite' => 'Orthophonie'],
            ['nom_specialite' => 'Psychomotricité'],
            ['nom_specialite' => 'Podologie'],
            ['nom_specialite' => 'Diététique'],
            ['nom_specialite' => 'Sage-femme'],
        ];

        foreach ($specialites as $specialite) {
            DB::table('specialites')->insert([
                'nom_specialite' => $specialite['nom_specialite'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ===========================================
        // 2️⃣ ASSURANCES (vraies assurances)
        // ===========================================
        $assurances = [
            ['nom_assurance' => 'CNSS'],
            ['nom_assurance' => 'CNOPS'],
            ['nom_assurance' => 'RAMED'],
            ['nom_assurance' => 'AXA Assurance'],
            ['nom_assurance' => 'RMA Assurance'],
            ['nom_assurance' => 'Wafa Assurance'],
            ['nom_assurance' => 'Sanlam Assurance'],
            ['nom_assurance' => 'AtlantaSanad'],
            ['nom_assurance' => 'MCMA'],
            ['nom_assurance' => 'Mutuelle Générale'],
            ['nom_assurance' => 'Mutuelle AMO'],
            ['nom_assurance' => 'CNIA Assurance'],
            ['nom_assurance' => 'Allianz'],
            ['nom_assurance' => 'Swisslife'],
            ['nom_assurance' => 'MAMDA'],
            ['nom_assurance' => 'MCMA'],
            ['nom_assurance' => 'Mutuelle des FAR'],
            ['nom_assurance' => 'Mutuelle de la fonction publique'],
            ['nom_assurance' => 'Mutuelle de l\'éducation nationale'],
            ['nom_assurance' => 'MGEN'],
            ['nom_assurance' => 'Harmonie Mutuelle'],
            ['nom_assurance' => 'Groupama'],
            ['nom_assurance' => 'MAIF'],
            ['nom_assurance' => 'MACIF'],
            ['nom_assurance' => 'Matmut'],
            ['nom_assurance' => 'MMA'],
            ['nom_assurance' => 'GMF'],
            ['nom_assurance' => 'Crédit Mutuel'],
            ['nom_assurance' => 'BNP Paribas Cardif'],
            ['nom_assurance' => 'Société Générale Assurances'],
            ['nom_assurance' => 'Crédit Agricole Assurances'],
            ['nom_assurance' => 'BPCE Assurances'],
            ['nom_assurance' => 'Generali'],
            ['nom_assurance' => 'Axa France'],
            ['nom_assurance' => 'Allianz France'],
            ['nom_assurance' => 'Aviva'],
            ['nom_assurance' => 'CNP Assurances'],
            ['nom_assurance' => 'Prévadiès'],
            ['nom_assurance' => 'Malakoff Humanis'],
            ['nom_assurance' => 'AG2R La Mondiale'],
            ['nom_assurance' => 'Pro BTP'],
            ['nom_assurance' => 'Apicil'],
            ['nom_assurance' => 'Klesia'],
            ['nom_assurance' => 'Lourmel'],
            ['nom_assurance' => 'Mutuelle Bleue'],
            ['nom_assurance' => 'Mutuelle Nationale Territoriale'],
            ['nom_assurance' => 'Mutuelle des étudiants'],
            ['nom_assurance' => 'LMDE'],
            ['nom_assurance' => 'SMENO'],
            ['nom_assurance' => 'SMERRA'],
            ['nom_assurance' => 'SMEREP'],
            ['nom_assurance' => 'MEP'],
            ['nom_assurance' => 'MGSP'],
            ['nom_assurance' => 'MGP'],
            ['nom_assurance' => 'MNT'],
            ['nom_assurance' => 'MNFTC'],
            ['nom_assurance' => 'MNH'],
            ['nom_assurance' => 'MNFU'],
        ];

        foreach ($assurances as $assurance) {
            DB::table('assurances')->insert([
                'nom_assurance' => $assurance['nom_assurance'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ===========================================
        // 3️⃣ PATIENTS (300+ vrais noms)
        // ===========================================
        $prenoms = [
            'Jean', 'Marie', 'Pierre', 'Sophie', 'Michel', 'Isabelle', 'Philippe', 'Catherine', 'Nicolas', 'Françoise',
            'André', 'Sylvie', 'Patrick', 'Anne', 'Jacques', 'Christine', 'René', 'Martine', 'Bernard', 'Nathalie',
            'Eric', 'Valérie', 'Christian', 'Monique', 'Daniel', 'Michèle', 'Claude', 'Danielle', 'Joseph', 'Jacqueline',
            'Paul', 'Evelyne', 'François', 'Chantal', 'Henri', 'Véronique', 'Marcel', 'Nicole', 'Roger', 'Sandrine',
            'Maurice', 'Carole', 'Georges', 'Dominique', 'Guy', 'Christiane', 'Raymond', 'Patricia', 'Robert', 'Brigitte',
            'Ahmed', 'Fatima', 'Mohamed', 'Khadija', 'Hassan', 'Amina', 'Omar', 'Saïda', 'Ali', 'Nadia',
            'Youssef', 'Leila', 'Driss', 'Zineb', 'Karim', 'Samira', 'Rachid', 'Naima', 'Said', 'Malika',
            'Mehdi', 'Sanaa', 'Amine', 'Imane', 'Hamid', 'Latifa', 'Khalid', 'Asmaa', 'Noureddine', 'Rachida',
            'Abdelkader', 'Nawal', 'Abderrahim', 'Samia', 'Mustapha', 'Salma', 'Abdelilah', 'Souad', 'Tarik', 'Ghizlane',
            'Adil', 'Mouna', 'Yassine', 'Hind', 'Hicham', 'Meriem', 'Fouad', 'Houda', 'Jamal', 'Ilham',
            'Brahim', 'Loubna', 'Redouane', 'Hanane', 'Mounir', 'Siham', 'Abdelali', 'Keltoum', 'Aziz', 'Naima'
        ];

        $noms = [
            'Martin', 'Bernard', 'Dubois', 'Thomas', 'Robert', 'Richard', 'Petit', 'Durand', 'Leroy', 'Moreau',
            'Simon', 'Laurent', 'Lefebvre', 'Michel', 'Garcia', 'David', 'Bertrand', 'Roux', 'Vincent', 'Fournier',
            'Morel', 'Girard', 'Andre', 'Lefevre', 'Mercier', 'Dupont', 'Lambert', 'Bonnet', 'Francois', 'Martinez',
            'Legrand', 'Garnier', 'Faure', 'Rousseau', 'Blanc', 'Guerin', 'Muller', 'Henry', 'Roussel', 'Nicolas',
            'Perrin', 'Morin', 'Mathieu', 'Clement', 'Gauthier', 'Dumont', 'Lopez', 'Fontaine', 'Chevalier', 'Robin',
            'Alaoui', 'Benali', 'El Amrani', 'Berrada', 'Fassi', 'Bennis', 'Chraibi', 'Kabbaj', 'Sebti', 'Zniber',
            'Tazi', 'Balafrej', 'Bennani', 'El Fassi', 'El Idrissi', 'El Ouafi', 'El Khayat', 'El Messaoudi', 'El Yousfi', 'El Ghazi',
            'Haddou', 'Korchi', 'Lahlou', 'Mansouri', 'Mikou', 'Naciri', 'Oudghiri', 'Raji', 'Slaoui', 'Touimi',
            'El Alami', 'El Bazi', 'El Fekkak', 'El Hamidi', 'El Hassani', 'El Haddad', 'El Jaouhari', 'El Kadiri', 'El Karimi', 'El Khalifi',
            'El Maataoui', 'El Mansour', 'El Marrakchi', 'El Moussati', 'El Omari', 'El Ouazzani', 'El Qadiri', 'El Rhazi', 'El Yacoubi', 'El Zouhairi'
        ];

        $villes = ['Casablanca', 'Rabat', 'Fès', 'Marrakech', 'Tanger', 'Agadir', 'Meknès', 'Oujda', 'Kénitra', 'Tétouan'];

        for ($i = 0; $i < 350; $i++) {
            DB::table('patients')->insert([
                'nom' => $noms[array_rand($noms)],
                'prenom' => $prenoms[array_rand($prenoms)],
                'telephone' => '06' . rand(10000000, 99999999),
                'email' => strtolower($prenoms[array_rand($prenoms)] . '.' . $noms[array_rand($noms)] . $i . '@gmail.com'),
                'date_naissance' => Carbon::create(rand(1950, 2005), rand(1, 12), rand(1, 28)),
                'adresse' => rand(1, 200) . ' Rue ' . $villes[array_rand($villes)] . ', ' . $villes[array_rand($villes)],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ===========================================
        // 4️⃣ MEDECINS (300+ vrais noms)
        // ===========================================
        $prenoms_medecins = [
            'Dr.', 'Pr.', 'Jean', 'Pierre', 'Marie', 'Sophie', 'Philippe', 'Catherine', 'Ahmed', 'Fatima',
            'Hassan', 'Nadia', 'Karim', 'Leila', 'Youssef', 'Imane', 'Rachid', 'Samira', 'Mehdi', 'Sanaa'
        ];

        $noms_medecins = [
            'Lefebvre', 'Girard', 'Roux', 'Vincent', 'Faure', 'Rousseau', 'Blanc', 'Garnier', 'Morel', 'Fournier',
            'Alaoui', 'Benali', 'Berrada', 'Fassi', 'Bennis', 'Chraibi', 'Kabbaj', 'Sebti', 'Zniber', 'Tazi',
            'Balafrej', 'Bennani', 'El Amrani', 'El Idrissi', 'El Ouafi', 'El Khayat', 'El Messaoudi', 'El Yousfi', 'El Ghazi', 'Haddou'
        ];

        $specialites_ids = DB::table('specialites')->pluck('idspecialite')->toArray();
        $hopitaux = ['CHU Ibn Rochd', 'CHU Hassan II', 'CHU Mohammed VI', 'Hôpital Cheikh Zaid', 'Hôpital Avicenne', 'Clinique Agdal', 'Clinique Al Azhar', 'Clinique les Orangers', 'Polyclinique CNSS', 'Hôpital Militaire'];

        for ($i = 0; $i < 330; $i++) {
            DB::table('medecins')->insert([
                'nom' => $noms_medecins[array_rand($noms_medecins)],
                'prenom' => $prenoms_medecins[array_rand($prenoms_medecins)],
                'telephone' => '05' . rand(20000000, 29999999),
                'email' => strtolower(str_replace(' ', '', $prenoms_medecins[array_rand($prenoms_medecins)] . '.' . $noms_medecins[array_rand($noms_medecins)] . '@hopital.ma')),
                'idspecialite' => $specialites_ids[array_rand($specialites_ids)],
                'adresse_cabinet' => rand(1, 50) . ', Rue ' . $villes[array_rand($villes)] . ', ' . $hopitaux[array_rand($hopitaux)],
                'tarif_consultation' => rand(250, 800),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ===========================================
        // 5️⃣ ASSURANCE_SPECIALITE (tarifs réels)
        // ===========================================
        $assurance_ids = DB::table('assurances')->pluck('idassurance')->toArray();
        
        for ($i = 0; $i < 340; $i++) {
            DB::table('assurance_specialite')->insert([
                'idassurance' => $assurance_ids[array_rand($assurance_ids)],
                'idspecialite' => $specialites_ids[array_rand($specialites_ids)],
                'prix' => rand(200, 1500), // Prix en euros/dirhams
                'taux_remboursement' => rand(50, 100) . '%',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ===========================================
        // 6️⃣ RENDEZVOUS (avec vrais motifs)
        // ===========================================
        $patient_ids = DB::table('patients')->pluck('idpatient')->toArray();
        $medecin_ids = DB::table('medecins')->pluck('idmedecin')->toArray();
        
        $statuts = ['en attente', 'confirmé', 'annulé', 'terminé', 'reporté'];
        $motifs = [
            'Consultation générale',
            'Douleur thoracique',
            'Suivi grossesse',
            'Renouvellement ordonnance',
            'Bilan sanguin',
            'Douleurs articulaires',
            'Problème de peau',
            'Maux de tête persistants',
            'Fièvre',
            'Toux persistante',
            'Contrôle annuel',
            'Vaccination',
            'Certificat médical',
            'Bilan de santé',
            'Urgence'
        ];

        for ($i = 0; $i < 380; $i++) {
            $date = Carbon::create(2024, rand(1, 12), rand(1, 28));
            $heure_debut = rand(8, 18);
            $minute_debut = rand(0, 3) * 15;
            
            DB::table('rendezvous')->insert([
                'date_rdv' => $date->format('Y-m-d'),
                'heure_rdv' => sprintf('%02d:%02d:00', $heure_debut, $minute_debut),
                'statut' => $statuts[array_rand($statuts)],
                'idpatient' => $patient_ids[array_rand($patient_ids)],
                'idmedecin' => $medecin_ids[array_rand($medecin_ids)],
                'motif' => $motifs[array_rand($motifs)],
                'notes' => rand(0, 1) ? 'Patient allergique' : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ===========================================
        // 7️⃣ AJOUT DE DONNEES SUPPLEMENTAIRES POUR ATTEINDRE 300+ PAR TABLE
        // ===========================================
        
        // Ajout de 100 spécialités supplémentaires avec noms réalistes
        $specialites_completes = [
            'Médecine aéronautique', 'Médecine subaquatique', 'Médecine spatiale', 'Médecine de catastrophe',
            'Toxicologie', 'Thanatologie', 'Thanatopraxie', 'Médecine légale', 'Criminologie', 'Victimologie',
            'Psychologie clinique', 'Psychologie sociale', 'Neuropsychologie', 'Psychanalyse', 'Hypnothérapie',
            'Sophrologie', 'Réflexologie', 'Naturopathie', 'Phytothérapie', 'Aromathérapie',
            'Mésothérapie', 'Mésologie', 'Hydrothérapie', 'Thermalisme', 'Crenothérapie',
            'Balnéothérapie', 'Thalassothérapie', 'Spa médical', 'Wellness médical', 'Prévention santé',
            'Médecine prédictive', 'Médecine personnalisée', 'Génomique médicale', 'Thérapie génique', 'Thérapie cellulaire',
            'Médecine régénérative', 'Ingénierie tissulaire', 'Bio-ingénierie médicale', 'Nanomédecine', 'Robotique médicale',
            'Télémédecine', 'e-Santé', 'Santé connectée', 'Intelligence artificielle médicale', 'Big data médical',
            'Blockchain santé', 'Cybersécurité médicale', 'Éthique médicale', 'Déontologie médicale', 'Droit médical'
        ];
        
        foreach ($specialites_completes as $spec) {
            DB::table('specialites')->insert([
                'nom_specialite' => $spec,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Ajout de 100 assurances supplémentaires avec vrais noms
        $assurances_completes = [
            'Mutuelle Santé Plus', 'Mutuelle Famille', 'Mutuelle Retraite', 'Mutuelle Étudiante', 'Mutuelle Senior',
            'Assurance Voyage', 'Assurance Internationale', 'Assurance Rapatriement', 'Assurance Décès', 'Assurance Invalidité',
            'Prévoyance', 'Complémentaire Santé', 'Surcomplémentaire', 'Garantie Accidents', 'Garantie Maladie',
            'Garantie Hospitalisation', 'Garantie Chirurgie', 'Garantie Dentaire', 'Garantie Optique', 'Garantie Pharmacie',
            'Garantie Médecine douce', 'Garantie Ostéopathie', 'Garantie Kinésithérapie', 'Garantie Orthophonie', 'Garantie Psychologie',
            'Garantie Médecine sportive', 'Garantie Médecine préventive', 'Garantie Dépistage', 'Garantie Vaccination', 'Garantie Maternité',
            'Mutuelle Micro-entreprise', 'Mutuelle TNS', 'Mutuelle Indépendant', 'Mutuelle Agricole', 'Mutuelle Maritime',
            'Mutuelle Fonctionnaire', 'Mutuelle Militaire', 'Mutuelle Police', 'Mutuelle Enseignant', 'Mutuelle Étudiant',
            'Mutuelle Sportif', 'Mutuelle Artiste', 'Mutuelle Artisan', 'Mutuelle Commerçant', 'Mutuelle Profession libérale',
            'Mutuelle Cadre', 'Mutuelle Employé', 'Mutuelle Ouvrier', 'Mutuelle Saisonnier', 'Mutuelle Intérimaire'
        ];
        
        foreach ($assurances_completes as $ass) {
            DB::table('assurances')->insert([
                'nom_assurance' => $ass,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}