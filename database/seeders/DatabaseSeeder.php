<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\Utilisateur;
use App\Models\Categorie;
use App\Models\Fournisseur;
use App\Models\Produit;
use App\Models\CodeBarre;
use App\Models\MouvementStock;
use App\Models\Scan;
use App\Models\Impression;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ══════════════════════════════════════════════
        // 1. RÔLES (3)
        // ══════════════════════════════════════════════
        $admin  = Role::firstOrCreate(['nom' => 'administrateur'], ['description' => 'Accès total']);
        $gest   = Role::firstOrCreate(['nom' => 'gestionnaire'],   ['description' => 'Gestion produits et stocks']);
        $oper   = Role::firstOrCreate(['nom' => 'operateur'],      ['description' => 'Opérations courantes']);
        $this->command->info('✅ Rôles : 3');

        // ══════════════════════════════════════════════
        // 2. UTILISATEURS (21)
        // ══════════════════════════════════════════════
        $utilisateurs = [
            // Administrateurs
            ['nom'=>'Minlo',    'prenom'=>'Cynthia',     'login'=>'admin',        'mot_de_passe'=>Hash::make('admin123'),   'role_id'=>$admin->id, 'actif'=>true],
            ['nom'=>'Souga',  'prenom'=>'Bphane',    'login'=>'admin2',       'mot_de_passe'=>Hash::make('admin123'),   'role_id'=>$admin->id, 'actif'=>true],

            // Gestionnaires
            ['nom'=>'Minlo',   'prenom'=>'Francoise',     'login'=>'gestionnaire', 'mot_de_passe'=>Hash::make('gest123'),    'role_id'=>$gest->id,  'actif'=>true],
            ['nom'=>'Mahop',    'prenom'=>'Samuel',   'login'=>'gest2',        'mot_de_passe'=>Hash::make('gest123'),    'role_id'=>$gest->id,  'actif'=>true],


            // Opérateurs
            ['nom'=>'Oumar',    'prenom'=>'Oumarou',   'login'=>'operateur',    'mot_de_passe'=>Hash::make('oper123'),    'role_id'=>$oper->id,  'actif'=>true],
            ['nom'=>'Biya',     'prenom'=>'Sandrine', 'login'=>'oper2',        'mot_de_passe'=>Hash::make('oper123'),    'role_id'=>$oper->id,  'actif'=>true],
            ['nom'=>'Mendo',    'prenom'=>'Georges',  'login'=>'oper3',        'mot_de_passe'=>Hash::make('oper123'),    'role_id'=>$oper->id,  'actif'=>true],
            ['nom'=>'Nguele',   'prenom'=>'Alice',    'login'=>'oper4',        'mot_de_passe'=>Hash::make('oper123'),    'role_id'=>$oper->id,  'actif'=>true],

        ];

        foreach ($utilisateurs as $u) {
            Utilisateur::firstOrCreate(['login' => $u['login']], $u);
        }
        $this->command->info('✅ Utilisateurs : ' . count($utilisateurs));

        // ══════════════════════════════════════════════
        // 3. CATÉGORIES (20)
        // ══════════════════════════════════════════════
        $cats = [
            ['nom'=>'Alimentation',          'description'=>'Produits alimentaires et boissons'],
            ['nom'=>'Électronique',           'description'=>'Appareils et accessoires électroniques'],
            ['nom'=>'Pharmacie',             'description'=>'Médicaments et produits de santé'],
            ['nom'=>'Cosmétique',            'description'=>'Soins et produits de beauté'],
            ['nom'=>'Papeterie',             'description'=>'Fournitures de bureau et scolaires'],
            ['nom'=>'Vêtements',             'description'=>'Habillement adulte et enfant'],
            ['nom'=>'Chaussures',            'description'=>'Chaussures et accessoires'],
            ['nom'=>'Hygiène',               'description'=>'Produits d\'hygiène corporelle'],
            ['nom'=>'Informatique',          'description'=>'Ordinateurs, périphériques et logiciels'],
            ['nom'=>'Téléphonie',            'description'=>'Téléphones mobiles et accessoires'],
            ['nom'=>'Électroménager',        'description'=>'Appareils ménagers'],
            ['nom'=>'Jouets',                'description'=>'Jouets et jeux pour enfants'],
            ['nom'=>'Sports & Loisirs',      'description'=>'Articles de sport et loisirs'],
            ['nom'=>'Auto & Moto',           'description'=>'Pièces et accessoires auto et moto'],
            ['nom'=>'Quincaillerie',         'description'=>'Outils et matériaux de construction'],
            ['nom'=>'Librairie',             'description'=>'Livres, magazines et fournitures'],
            ['nom'=>'Agriculture',           'description'=>'Intrants et outils agricoles'],
            ['nom'=>'Boissons',              'description'=>'Boissons alcoolisées et non alcoolisées'],
            ['nom'=>'Surgelés',              'description'=>'Produits surgelés et réfrigérés'],
            ['nom'=>'Bio & Naturel',         'description'=>'Produits biologiques et naturels'],
        ];

        foreach ($cats as $c) {
            Categorie::firstOrCreate(['nom' => $c['nom']], $c);
        }
        $this->command->info('✅ Catégories : ' . count($cats));

        // Recharge les catégories
        $categories = Categorie::all()->keyBy('nom');

        // ══════════════════════════════════════════════
        // 4. FOURNISSEURS (20)
        // ══════════════════════════════════════════════
        $fourns = [
            ['nom'=>'Importex Cameroun',        'contact'=>'Dupont Alain',   'telephone'=>'+237699001001', 'email'=>'alain@importex.cm',    'adresse'=>'Rue de l\'Indépendance, Yaoundé'],
            ['nom'=>'DistribPro Yaoundé',       'contact'=>'Minka Sara',     'telephone'=>'+237699001002', 'email'=>'sara@distribpro.cm',   'adresse'=>'Avenue Kennedy, Yaoundé'],
            ['nom'=>'PharmaCo Douala',          'contact'=>'Koumba René',    'telephone'=>'+237699001003', 'email'=>'rene@pharmaco.cm',     'adresse'=>'Boulevard de la Liberté, Douala'],
            ['nom'=>'TechAfrique SARL',         'contact'=>'Ndam Patrick',   'telephone'=>'+237699001004', 'email'=>'patrick@techafrique.cm','adresse'=>'Zone Industrielle Bassa, Douala'],
            ['nom'=>'CosmétiqueXpert',          'contact'=>'Bello Fatima',   'telephone'=>'+237699001005', 'email'=>'fatima@cosmetiq.cm',   'adresse'=>'Marché Mokolo, Yaoundé'],
            ['nom'=>'AgroPlus Cameroun',        'contact'=>'Fotso Simon',    'telephone'=>'+237699001006', 'email'=>'simon@agroplus.cm',    'adresse'=>'Route Nationale 1, Bafoussam'],
            ['nom'=>'ElectroCam',               'contact'=>'Manga Louis',    'telephone'=>'+237699001007', 'email'=>'louis@electrocam.cm',  'adresse'=>'Carrefour Warda, Douala'],
            ['nom'=>'Textiles du Wouri',        'contact'=>'Djilla Aminata', 'telephone'=>'+237699001008', 'email'=>'amin@textilwouri.cm',  'adresse'=>'Akwa, Douala'],
            ['nom'=>'PapétieCentrale',          'contact'=>'Abena Céline',   'telephone'=>'+237699001009', 'email'=>'celine@papetie.cm',   'adresse'=>'Centre-ville, Ebolowa'],
            ['nom'=>'SportMax Cam',             'contact'=>'Tchamba Hervé',  'telephone'=>'+237699001010', 'email'=>'herve@sportmax.cm',    'adresse'=>'Omnisports, Yaoundé'],
            ['nom'=>'Quincail Pro',             'contact'=>'Nkoa Justin',    'telephone'=>'+237699001011', 'email'=>'justin@quincailpro.cm','adresse'=>'Carrefour Nlongkak, Yaoundé'],
            ['nom'=>'BioNature SARL',           'contact'=>'Enow Grace',     'telephone'=>'+237699001012', 'email'=>'grace@bionature.cm',   'adresse'=>'Bonanjo, Douala'],
            ['nom'=>'SurgePro Cameroun',        'contact'=>'Ngoua Alban',    'telephone'=>'+237699001013', 'email'=>'alban@surgepro.cm',    'adresse'=>'Zone Franche, Kribi'],
            ['nom'=>'MobilTech SARL',           'contact'=>'Bikoro Jeanne',  'telephone'=>'+237699001014', 'email'=>'jeanne@mobiltech.cm',  'adresse'=>'Rue Foch, Douala'],
            ['nom'=>'AutoPièces CM',            'contact'=>'Mbom Edouard',   'telephone'=>'+237699001015', 'email'=>'edo@autopièces.cm',    'adresse'=>'Tsinga, Yaoundé'],
            ['nom'=>'JouetsMagiques',           'contact'=>'Kameni Rosalie', 'telephone'=>'+237699001016', 'email'=>'rosa@jouets.cm',       'adresse'=>'Marché Central, Bafoussam'],
            ['nom'=>'LibrairieNation',          'contact'=>'Tabi Samuel',    'telephone'=>'+237699001017', 'email'=>'samuel@libnation.cm',  'adresse'=>'Quartier Bastos, Yaoundé'],
            ['nom'=>'BoissonsAfrique',          'contact'=>'Mebenga Lucie',  'telephone'=>'+237699001018', 'email'=>'lucie@boisafrique.cm', 'adresse'=>'Pk11, Douala'],
            ['nom'=>'ÉlectroHome',              'contact'=>'Nseke Bruno',    'telephone'=>'+237699001019', 'email'=>'bruno@electrohome.cm', 'adresse'=>'Akwa North, Douala'],
            ['nom'=>'HygiènePlus',              'contact'=>'Onana Marlène',  'telephone'=>'+237699001020', 'email'=>'marlene@hygieneplus.cm','adresse'=>'Mvog-Ada, Yaoundé'],
        ];

        foreach ($fourns as $f) {
            Fournisseur::firstOrCreate(['nom' => $f['nom']], $f);
        }
        $this->command->info('✅ Fournisseurs : ' . count($fourns));

        $fournisseurs = Fournisseur::all();

        // ══════════════════════════════════════════════
        // 5. PRODUITS (30)
        // ══════════════════════════════════════════════
        $produits = [
            // Alimentation
            ['reference'=>'ALI-001','nom'=>'Lait entier 1L',          'prix'=>500,   'quantite'=>120,'seuil_alerte'=>15,'cat'=>'Alimentation',  'fourn'=>'Importex Cameroun'],
            ['reference'=>'ALI-002','nom'=>'Sucre blanc 1kg',          'prix'=>750,   'quantite'=>200,'seuil_alerte'=>20,'cat'=>'Alimentation',  'fourn'=>'Importex Cameroun'],
            ['reference'=>'ALI-003','nom'=>'Huile de palme 1L',        'prix'=>1200,  'quantite'=>80, 'seuil_alerte'=>10,'cat'=>'Alimentation',  'fourn'=>'AgroPlus Cameroun'],
            ['reference'=>'ALI-004','nom'=>'Farine de blé 2kg',        'prix'=>1500,  'quantite'=>50, 'seuil_alerte'=>8, 'cat'=>'Alimentation',  'fourn'=>'AgroPlus Cameroun'],
            ['reference'=>'ALI-005','nom'=>'Riz long grain 5kg',       'prix'=>3500,  'quantite'=>40, 'seuil_alerte'=>5, 'cat'=>'Alimentation',  'fourn'=>'Importex Cameroun'],

            // Électronique
            ['reference'=>'ELC-001','nom'=>'Câble USB-C 2m',           'prix'=>2500,  'quantite'=>3,  'seuil_alerte'=>5, 'cat'=>'Électronique',  'fourn'=>'TechAfrique SARL'],
            ['reference'=>'ELC-002','nom'=>'Chargeur 65W USB-C',       'prix'=>8500,  'quantite'=>15, 'seuil_alerte'=>5, 'cat'=>'Électronique',  'fourn'=>'TechAfrique SARL'],
            ['reference'=>'ELC-003','nom'=>'Écouteurs Bluetooth',       'prix'=>12000, 'quantite'=>20, 'seuil_alerte'=>5, 'cat'=>'Électronique',  'fourn'=>'ElectroCam'],
            ['reference'=>'ELC-004','nom'=>'Batterie externe 20000mAh', 'prix'=>18000, 'quantite'=>8,  'seuil_alerte'=>3, 'cat'=>'Électronique',  'fourn'=>'TechAfrique SARL'],

            // Pharmacie
            ['reference'=>'PHA-001','nom'=>'Paracétamol 500mg x12',   'prix'=>800,   'quantite'=>4,  'seuil_alerte'=>10,'cat'=>'Pharmacie',     'fourn'=>'PharmaCo Douala'],
            ['reference'=>'PHA-002','nom'=>'Vitamine C 1000mg x30',    'prix'=>1200,  'quantite'=>0,  'seuil_alerte'=>5, 'cat'=>'Pharmacie',     'fourn'=>'PharmaCo Douala'],
            ['reference'=>'PHA-003','nom'=>'Ibuprofène 400mg x10',     'prix'=>900,   'quantite'=>30, 'seuil_alerte'=>10,'cat'=>'Pharmacie',     'fourn'=>'PharmaCo Douala'],
            ['reference'=>'PHA-004','nom'=>'Sérum physiologique 250ml','prix'=>600,   'quantite'=>45, 'seuil_alerte'=>10,'cat'=>'Pharmacie',     'fourn'=>'PharmaCo Douala'],

            // Cosmétique
            ['reference'=>'COS-001','nom'=>'Crème solaire SPF50 200ml','prix'=>4500,  'quantite'=>25, 'seuil_alerte'=>5, 'cat'=>'Cosmétique',    'fourn'=>'CosmétiqueXpert'],
            ['reference'=>'COS-002','nom'=>'Gel douche 500ml',          'prix'=>2200,  'quantite'=>60, 'seuil_alerte'=>10,'cat'=>'Cosmétique',    'fourn'=>'CosmétiqueXpert'],
            ['reference'=>'COS-003','nom'=>'Lotion hydratante 300ml',   'prix'=>3800,  'quantite'=>35, 'seuil_alerte'=>8, 'cat'=>'Cosmétique',    'fourn'=>'CosmétiqueXpert'],

            // Papeterie
            ['reference'=>'PAP-001','nom'=>'Stylo bille bleu x12',     'prix'=>1500,  'quantite'=>3,  'seuil_alerte'=>5, 'cat'=>'Papeterie',     'fourn'=>'PapétieCentrale'],
            ['reference'=>'PAP-002','nom'=>'Cahier 200 pages grand',    'prix'=>1200,  'quantite'=>80, 'seuil_alerte'=>15,'cat'=>'Papeterie',     'fourn'=>'PapétieCentrale'],
            ['reference'=>'PAP-003','nom'=>'Ramette papier A4 500f',    'prix'=>5500,  'quantite'=>20, 'seuil_alerte'=>5, 'cat'=>'Papeterie',     'fourn'=>'PapétieCentrale'],

            // Informatique
            ['reference'=>'INF-001','nom'=>'Souris sans fil',           'prix'=>8500,  'quantite'=>12, 'seuil_alerte'=>3, 'cat'=>'Informatique',  'fourn'=>'TechAfrique SARL'],
            ['reference'=>'INF-002','nom'=>'Clavier USB azerty',        'prix'=>9000,  'quantite'=>8,  'seuil_alerte'=>3, 'cat'=>'Informatique',  'fourn'=>'TechAfrique SARL'],
            ['reference'=>'INF-003','nom'=>'Clé USB 64Go',              'prix'=>6000,  'quantite'=>25, 'seuil_alerte'=>5, 'cat'=>'Informatique',  'fourn'=>'TechAfrique SARL'],

            // Téléphonie
            ['reference'=>'TEL-001','nom'=>'Coque iPhone 14 Pro',       'prix'=>3500,  'quantite'=>18, 'seuil_alerte'=>5, 'cat'=>'Téléphonie',    'fourn'=>'MobilTech SARL'],
            ['reference'=>'TEL-002','nom'=>'Verre trempé Samsung S23',  'prix'=>2500,  'quantite'=>22, 'seuil_alerte'=>5, 'cat'=>'Téléphonie',    'fourn'=>'MobilTech SARL'],

            // Boissons
            ['reference'=>'BOI-001','nom'=>'Castel Bière 65cl',         'prix'=>800,   'quantite'=>144,'seuil_alerte'=>24,'cat'=>'Boissons',      'fourn'=>'BoissonsAfrique'],
            ['reference'=>'BOI-002','nom'=>'Eau minérale 1,5L',         'prix'=>350,   'quantite'=>200,'seuil_alerte'=>30,'cat'=>'Boissons',      'fourn'=>'BoissonsAfrique'],
            ['reference'=>'BOI-003','nom'=>'Jus orange 1L Tetra',       'prix'=>900,   'quantite'=>0,  'seuil_alerte'=>12,'cat'=>'Boissons',      'fourn'=>'BoissonsAfrique'],

            // Hygiène
            ['reference'=>'HYG-001','nom'=>'Savon Palmolive 90g',       'prix'=>450,   'quantite'=>150,'seuil_alerte'=>20,'cat'=>'Hygiène',       'fourn'=>'HygiènePlus'],
            ['reference'=>'HYG-002','nom'=>'Dentifrice Colgate 75ml',   'prix'=>700,   'quantite'=>90, 'seuil_alerte'=>15,'cat'=>'Hygiène',       'fourn'=>'HygiènePlus'],
            ['reference'=>'HYG-003','nom'=>'Déodorant Rexona 150ml',    'prix'=>2200,  'quantite'=>2,  'seuil_alerte'=>5, 'cat'=>'Hygiène',       'fourn'=>'HygiènePlus'],
        ];

        $produitIds = [];
        foreach ($produits as $p) {
            $cat   = $categories->get($p['cat']);
            $fourn = $fournisseurs->where('nom', $p['fourn'])->first();

            $produit = Produit::firstOrCreate(
                ['reference' => $p['reference']],
                [
                    'nom'           => $p['nom'],
                    'description'   => 'Produit de la catégorie ' . $p['cat'],
                    'prix'          => $p['prix'],
                    'quantite'      => $p['quantite'],
                    'seuil_alerte'  => $p['seuil_alerte'],
                    'categorie_id'  => $cat?->id,
                    'fournisseur_id'=> $fourn?->id,
                ]
            );
            $produitIds[] = $produit->id;
        }
        $this->command->info('✅ Produits : ' . count($produits));

        $tousLesProduits    = Produit::all();
        $tousLesUtilisateurs = Utilisateur::all();

        // ══════════════════════════════════════════════
        // 6. CODES-BARRES (20)
        // ══════════════════════════════════════════════
        $formats = ['EAN13','CODE128','QRCODE','UPC','CODE39'];
        $codesData = [];

        foreach ($tousLesProduits->take(20) as $i => $produit) {
            $format = $formats[$i % count($formats)];
            $codesData[] = [
                'produit_id'      => $produit->id,
                'format'          => $format,
                'valeur'          => $produit->reference,
                'contenu_qr'      => $format === 'QRCODE'
                    ? json_encode(['nom'=>$produit->nom,'prix'=>$produit->prix,'ref'=>$produit->reference])
                    : null,
                'date_generation' => now()->subDays(rand(1, 30)),
                'chemin_image'    => null, // sera généré lors du vrai appel API
                'created_at'      => now()->subDays(rand(1, 30)),
                'updated_at'      => now(),
            ];
        }

        foreach ($codesData as $c) {
            CodeBarre::firstOrCreate(
                ['valeur' => $c['valeur'], 'produit_id' => $c['produit_id']],
                $c
            );
        }
        $this->command->info('✅ Codes-barres : ' . count($codesData));

        $tousLesCodes = CodeBarre::all();

        // ══════════════════════════════════════════════
        // 7. MOUVEMENTS DE STOCK (25)
        // ══════════════════════════════════════════════
        $types = ['ENTREE', 'SORTIE', 'INVENTAIRE'];
        $motifs = [
            'ENTREE'     => ['Livraison fournisseur', 'Réapprovisionnement', 'Retour client', 'Transfert entrepôt'],
            'SORTIE'     => ['Vente comptoir', 'Commande client', 'Casse', 'Don association'],
            'INVENTAIRE' => ['Inventaire mensuel', 'Contrôle annuel', 'Vérification stock'],
        ];

        $mouvementsInseres = 0;
        foreach ($tousLesProduits->take(25) as $i => $produit) {
            $type   = $types[$i % count($types)];
            $qte    = rand(1, 20);
            $user   = $tousLesUtilisateurs->random();

            MouvementStock::create([
                'type'           => $type,
                'quantite'       => $qte,
                'motif'          => $motifs[$type][array_rand($motifs[$type])],
                'date_mouvement' => now()->subDays(rand(0, 60))->subHours(rand(0, 23)),
                'produit_id'     => $produit->id,
                'utilisateur_id' => $user->id,
                'created_at'     => now()->subDays(rand(0, 60)),
                'updated_at'     => now(),
            ]);
            $mouvementsInseres++;
        }
        $this->command->info('✅ Mouvements de stock : ' . $mouvementsInseres);

        // ══════════════════════════════════════════════
        // 8. SCANS (20)
        // ══════════════════════════════════════════════
        $sources = ['USB', 'WEBCAM', 'SMARTPHONE'];
        $scansInseres = 0;

        foreach ($tousLesCodes->take(20) as $i => $code) {
            $user = $tousLesUtilisateurs->random();
            Scan::create([
                'source'         => $sources[$i % count($sources)],
                'date_scan'      => now()->subDays(rand(0, 30))->subMinutes(rand(0, 59)),
                'produit_id'     => $code->produit_id,
                'utilisateur_id' => $user->id,
                'created_at'     => now()->subDays(rand(0, 30)),
                'updated_at'     => now(),
            ]);
            $scansInseres++;
        }
        $this->command->info('✅ Scans : ' . $scansInseres);

        // ══════════════════════════════════════════════
        // 9. IMPRESSIONS (20)
        // ══════════════════════════════════════════════
        $tailles  = ['5x3cm', '10x5cm', '7x4cm', '4x2cm', '8x6cm'];
        $couleurs = ['Noir/Blanc', 'Couleur', 'Bleu/Blanc', 'Rouge/Blanc', 'Noir/Jaune'];
        $impInseres = 0;

        foreach ($tousLesCodes->take(20) as $i => $code) {
            $user = $tousLesUtilisateurs->random();
            Impression::create([
                'nombre'          => rand(1, 50),
                'taille'          => $tailles[$i % count($tailles)],
                'couleur'         => $couleurs[$i % count($couleurs)],
                'date_impression' => now()->subDays(rand(0, 30))->subMinutes(rand(0, 59)),
                'code_barre_id'   => $code->id,
                'utilisateur_id'  => $user->id,
                'created_at'      => now()->subDays(rand(0, 30)),
                'updated_at'      => now(),
            ]);
            $impInseres++;
        }
        $this->command->info('✅ Impressions : ' . $impInseres);

        // ══════════════════════════════════════════════
        // RÉSUMÉ FINAL
        // ══════════════════════════════════════════════
        $this->command->info('');
        $this->command->info('🎉 Base de données remplie avec succès !');
        $this->command->info('');
        $this->command->info('📊 Récapitulatif :');
        $this->command->table(
            ['Table', 'Enregistrements'],
            [
                ['role',           Role::count()],
                ['utilisateur',    Utilisateur::count()],
                ['categorie',      Categorie::count()],
                ['fournisseur',    Fournisseur::count()],
                ['produit',        Produit::count()],
                ['code_barre',     CodeBarre::count()],
                ['mouvement_stock',MouvementStock::count()],
                ['scan',           Scan::count()],
                ['impression',     Impression::count()],
            ]
        );
        $this->command->info('');
        $this->command->info('🔐 Comptes disponibles :');
        $this->command->info('   admin        / admin123  → Administrateur');
        $this->command->info('   gestionnaire / gest123   → Gestionnaire');
        $this->command->info('   operateur    / oper123   → Opérateur');
    }
}