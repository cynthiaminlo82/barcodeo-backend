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

class AjoutDonneesSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('🚀 Ajout de 30 données supplémentaires par table...');
        $this->command->info('');

        // ══════════════════════════════════════════════
        // 1. CATÉGORIES — 30 nouvelles
        // ══════════════════════════════════════════════
        $nouvellesCategories = [
            ['nom' => 'Mobilier',            'description' => 'Meubles et équipements intérieurs'],
            ['nom' => 'Décoration',          'description' => 'Articles de décoration maison'],
            ['nom' => 'Jardinage',           'description' => 'Outils et plantes pour jardin'],
            ['nom' => 'Pêche',               'description' => 'Matériel de pêche et accessoires'],
            ['nom' => 'Chasse',              'description' => 'Équipements de chasse'],
            ['nom' => 'Musique',             'description' => 'Instruments et accessoires musicaux'],
            ['nom' => 'Photo & Vidéo',       'description' => 'Appareils photo et caméras'],
            ['nom' => 'Bébé & Puériculture', 'description' => 'Produits pour bébés et jeunes enfants'],
            ['nom' => 'Animaux',             'description' => 'Nourriture et accessoires animaux'],
            ['nom' => 'Cuisine',             'description' => 'Ustensiles et équipements de cuisine'],
            ['nom' => 'Boulangerie',         'description' => 'Farines, levures et ingrédients de boulangerie'],
            ['nom' => 'Confiserie',          'description' => 'Bonbons, chocolats et sucreries'],
            ['nom' => 'Épicerie fine',       'description' => 'Produits épicerie haut de gamme'],
            ['nom' => 'Matériaux BTP',       'description' => 'Ciment, fer et matériaux de construction'],
            ['nom' => 'Peinture',            'description' => 'Peintures et accessoires de peinture'],
            ['nom' => 'Plomberie',           'description' => 'Tuyaux et accessoires de plomberie'],
            ['nom' => 'Électricité',         'description' => 'Câbles, prises et installations électriques'],
            ['nom' => 'Sécurité',            'description' => 'Caméras et systèmes de sécurité'],
            ['nom' => 'Fournitures médicales','description' => 'Matériel médical et paramédical'],
            ['nom' => 'Optique',             'description' => 'Lunettes et lentilles de contact'],
            ['nom' => 'Montres & Bijoux',    'description' => 'Montres, bijoux et accessoires'],
            ['nom' => 'Maroquinerie',        'description' => 'Sacs, portefeuilles et ceintures'],
            ['nom' => 'Voyages',             'description' => 'Bagages et accessoires de voyage'],
            ['nom' => 'Climatisation',       'description' => 'Climatiseurs et ventilateurs'],
            ['nom' => 'Énergie solaire',     'description' => 'Panneaux solaires et batteries'],
            ['nom' => 'Imprimerie',          'description' => 'Encres, papiers et consommables'],
            ['nom' => 'Téléviseurs',         'description' => 'Téléviseurs et accessoires home cinéma'],
            ['nom' => 'Vélos & Trottinettes','description' => 'Vélos, trottinettes et accessoires'],
            ['nom' => 'Fitness',             'description' => 'Équipements de fitness et musculation'],
            ['nom' => 'Arts & Artisanat',    'description' => 'Matériaux artistiques et artisanaux'],
        ];

        $catsAjoutees = 0;
        foreach ($nouvellesCategories as $cat) {
            if (!Categorie::where('nom', $cat['nom'])->exists()) {
                Categorie::create($cat);
                $catsAjoutees++;
            }
        }
        $this->command->info("✅ Catégories ajoutées : $catsAjoutees");

        // ══════════════════════════════════════════════
        // 2. FOURNISSEURS — 30 nouveaux
        // ══════════════════════════════════════════════
        $nouveauxFournisseurs = [
            ['nom' => 'MeubleCam SARL',        'contact' => 'Amvam Pierre',    'telephone' => '+237699002001', 'email' => 'pierre@meublecam.cm',     'adresse' => 'Biyem-Assi, Yaoundé'],
            ['nom' => 'DécorPlus',             'contact' => 'Ndongo Rachel',   'telephone' => '+237699002002', 'email' => 'rachel@decorplus.cm',      'adresse' => 'Ngousso, Yaoundé'],
            ['nom' => 'GardenXpert',           'contact' => 'Mbia Thomas',     'telephone' => '+237699002003', 'email' => 'thomas@gardenx.cm',        'adresse' => 'Mendong, Yaoundé'],
            ['nom' => 'MusiqueAfrique',        'contact' => 'Ebode Sandra',    'telephone' => '+237699002004', 'email' => 'sandra@musiqueafrique.cm', 'adresse' => 'Bonamoussadi, Douala'],
            ['nom' => 'BébéConfort',           'contact' => 'Ngon Martine',    'telephone' => '+237699002005', 'email' => 'martine@bebeconfort.cm',   'adresse' => 'Omnisports, Yaoundé'],
            ['nom' => 'AnimalHome',            'contact' => 'Atangana Guy',    'telephone' => '+237699002006', 'email' => 'guy@animalhome.cm',        'adresse' => 'Bastos, Yaoundé'],
            ['nom' => 'CuisinePro',            'contact' => 'Nkoa Estelle',    'telephone' => '+237699002007', 'email' => 'estelle@cuisinepro.cm',    'adresse' => 'Akwa, Douala'],
            ['nom' => 'BoulangerieCentrale',   'contact' => 'Mvogo Denis',     'telephone' => '+237699002008', 'email' => 'denis@boulcent.cm',        'adresse' => 'Nkolbisson, Yaoundé'],
            ['nom' => 'ConfiserieDouce',       'contact' => 'Biloa Christine', 'telephone' => '+237699002009', 'email' => 'christine@confiserie.cm',  'adresse' => 'Deido, Douala'],
            ['nom' => 'ÉpicerieRoyale',        'contact' => 'Owono Bernard',   'telephone' => '+237699002010', 'email' => 'bernard@epiceroyale.cm',   'adresse' => 'Centre-ville, Yaoundé'],
            ['nom' => 'CimentCam',             'contact' => 'Nnanga Alexis',   'telephone' => '+237699002011', 'email' => 'alexis@cimentcam.cm',      'adresse' => 'Zone Industrielle, Douala'],
            ['nom' => 'PeinturePro',           'contact' => 'Mefane Sylvie',   'telephone' => '+237699002012', 'email' => 'sylvie@peinturepro.cm',    'adresse' => 'Makepe, Douala'],
            ['nom' => 'PlomberieExpress',      'contact' => 'Zolo Henri',      'telephone' => '+237699002013', 'email' => 'henri@plombex.cm',         'adresse' => 'New Bell, Douala'],
            ['nom' => 'ElectroPro',            'contact' => 'Abena Valérie',   'telephone' => '+237699002014', 'email' => 'val@electropro.cm',        'adresse' => 'Nkol-Eton, Yaoundé'],
            ['nom' => 'SecuriCam',             'contact' => 'Ndoumbe Paul',    'telephone' => '+237699002015', 'email' => 'paul@securicam.cm',        'adresse' => 'Bonapriso, Douala'],
            ['nom' => 'MédiSupply',            'contact' => 'Kamto Irène',     'telephone' => '+237699002016', 'email' => 'irene@medisupply.cm',      'adresse' => 'Ngoa-Ekele, Yaoundé'],
            ['nom' => 'OptiqueVision',         'contact' => 'Fezeu Roger',     'telephone' => '+237699002017', 'email' => 'roger@optiquevision.cm',   'adresse' => 'Centre-ville, Bafoussam'],
            ['nom' => 'BijouterieGold',        'contact' => 'Bello Aminata',   'telephone' => '+237699002018', 'email' => 'aminata@bijouxgold.cm',    'adresse' => 'Marché Sandaga, Douala'],
            ['nom' => 'MaroquerieStyle',       'contact' => 'Tabe Justin',     'telephone' => '+237699002019', 'email' => 'justin@maroqustyle.cm',    'adresse' => 'Mvog-Ada, Yaoundé'],
            ['nom' => 'TravelMax',             'contact' => 'Ngue Patricia',   'telephone' => '+237699002020', 'email' => 'patricia@travelmax.cm',    'adresse' => 'Bonanjo, Douala'],
            ['nom' => 'ClimaConfort',          'contact' => 'Ekani Serge',     'telephone' => '+237699002021', 'email' => 'serge@climaconfort.cm',    'adresse' => 'Logbessou, Douala'],
            ['nom' => 'SolaireCam',            'contact' => 'Manga Brigitte',  'telephone' => '+237699002022', 'email' => 'brigitte@solairecam.cm',   'adresse' => 'Essos, Yaoundé'],
            ['nom' => 'ImpressionRapide',      'contact' => 'Talla Mireille',  'telephone' => '+237699002023', 'email' => 'mireille@imprimrapide.cm', 'adresse' => 'Obili, Yaoundé'],
            ['nom' => 'TéléHome',              'contact' => 'Eba Christian',   'telephone' => '+237699002024', 'email' => 'christian@telehome.cm',    'adresse' => 'Bassa, Douala'],
            ['nom' => 'VéloCycle',             'contact' => 'Ngono Laure',     'telephone' => '+237699002025', 'email' => 'laure@velocycle.cm',       'adresse' => 'Mvan, Yaoundé'],
            ['nom' => 'FitnessCam',            'contact' => 'Ndi Albert',      'telephone' => '+237699002026', 'email' => 'albert@fitnesscam.cm',     'adresse' => 'Kotto, Douala'],
            ['nom' => 'ArtsAfricains',         'contact' => 'Zang Céleste',    'telephone' => '+237699002027', 'email' => 'celeste@artsafricains.cm', 'adresse' => 'Mvog-Betsi, Yaoundé'],
            ['nom' => 'PhotoEquip',            'contact' => 'Onana Fabrice',   'telephone' => '+237699002028', 'email' => 'fabrice@photoequip.cm',    'adresse' => 'Akwa, Douala'],
            ['nom' => 'CongeloFresh',          'contact' => 'Mendo Joséphine', 'telephone' => '+237699002029', 'email' => 'josephine@congelofresh.cm','adresse' => 'Nkol-Afeme, Yaoundé'],
            ['nom' => 'BioGreen',              'contact' => 'Abomo Léon',      'telephone' => '+237699002030', 'email' => 'leon@biogreen.cm',         'adresse' => 'Ngangue, Douala'],
        ];

        $fournsAjoutes = 0;
        foreach ($nouveauxFournisseurs as $f) {
            if (!Fournisseur::where('nom', $f['nom'])->exists()) {
                Fournisseur::create($f);
                $fournsAjoutes++;
            }
        }
        $this->command->info("✅ Fournisseurs ajoutés : $fournsAjoutes");

        // Recharge toutes les catégories et fournisseurs
        $categories  = Categorie::all();
        $fournisseurs = Fournisseur::all();

        // ══════════════════════════════════════════════
        // 3. PRODUITS — 30 nouveaux
        // ══════════════════════════════════════════════
        $nouveauxProduits = [
            ['reference'=>'MOB-001','nom'=>'Chaise de bureau ergonomique', 'prix'=>45000, 'quantite'=>12, 'seuil_alerte'=>3,  'cat'=>'Mobilier',         'fourn'=>'MeubleCam SARL'],
            ['reference'=>'MOB-002','nom'=>'Table de réunion 10 places',   'prix'=>120000,'quantite'=>4,  'seuil_alerte'=>2,  'cat'=>'Mobilier',         'fourn'=>'MeubleCam SARL'],
            ['reference'=>'DEC-001','nom'=>'Tableau décoratif africain',   'prix'=>15000, 'quantite'=>20, 'seuil_alerte'=>5,  'cat'=>'Décoration',       'fourn'=>'DécorPlus'],
            ['reference'=>'DEC-002','nom'=>'Vase céramique 30cm',          'prix'=>8500,  'quantite'=>30, 'seuil_alerte'=>5,  'cat'=>'Décoration',       'fourn'=>'DécorPlus'],
            ['reference'=>'JAR-001','nom'=>'Arrosoir 10L inox',            'prix'=>5500,  'quantite'=>15, 'seuil_alerte'=>3,  'cat'=>'Jardinage',        'fourn'=>'GardenXpert'],
            ['reference'=>'JAR-002','nom'=>'Terreau universel 20L',        'prix'=>4000,  'quantite'=>40, 'seuil_alerte'=>8,  'cat'=>'Jardinage',        'fourn'=>'GardenXpert'],
            ['reference'=>'MUS-001','nom'=>'Guitare acoustique folk',       'prix'=>65000, 'quantite'=>5,  'seuil_alerte'=>2,  'cat'=>'Musique',          'fourn'=>'MusiqueAfrique'],
            ['reference'=>'MUS-002','nom'=>'Djembé 35cm traditionnel',     'prix'=>25000, 'quantite'=>8,  'seuil_alerte'=>2,  'cat'=>'Musique',          'fourn'=>'MusiqueAfrique'],
            ['reference'=>'BEB-001','nom'=>'Poussette pliable légère',     'prix'=>85000, 'quantite'=>6,  'seuil_alerte'=>2,  'cat'=>'Bébé & Puériculture','fourn'=>'BébéConfort'],
            ['reference'=>'BEB-002','nom'=>'Couches bébé taille 3 x50',   'prix'=>6500,  'quantite'=>100,'seuil_alerte'=>20, 'cat'=>'Bébé & Puériculture','fourn'=>'BébéConfort'],
            ['reference'=>'ANI-001','nom'=>'Croquettes chien adulte 5kg',  'prix'=>12000, 'quantite'=>25, 'seuil_alerte'=>5,  'cat'=>'Animaux',          'fourn'=>'AnimalHome'],
            ['reference'=>'ANI-002','nom'=>'Litière chat 5L',              'prix'=>4500,  'quantite'=>30, 'seuil_alerte'=>8,  'cat'=>'Animaux',          'fourn'=>'AnimalHome'],
            ['reference'=>'CUI-001','nom'=>'Casserole inox 24cm',          'prix'=>9500,  'quantite'=>20, 'seuil_alerte'=>5,  'cat'=>'Cuisine',          'fourn'=>'CuisinePro'],
            ['reference'=>'CUI-002','nom'=>'Mixeur 600W',                  'prix'=>18000, 'quantite'=>10, 'seuil_alerte'=>3,  'cat'=>'Cuisine',          'fourn'=>'CuisinePro'],
            ['reference'=>'BOU-001','nom'=>'Levure boulangère 500g',       'prix'=>2500,  'quantite'=>60, 'seuil_alerte'=>10, 'cat'=>'Boulangerie',      'fourn'=>'BoulangerieCentrale'],
            ['reference'=>'CON-001','nom'=>'Chocolat noir 72% 200g',       'prix'=>3500,  'quantite'=>50, 'seuil_alerte'=>10, 'cat'=>'Confiserie',       'fourn'=>'ConfiserieDouce'],
            ['reference'=>'BTP-001','nom'=>'Ciment Portland 50kg',         'prix'=>8500,  'quantite'=>200,'seuil_alerte'=>30, 'cat'=>'Matériaux BTP',    'fourn'=>'CimentCam'],
            ['reference'=>'BTP-002','nom'=>'Fer à béton 12mm 6m',         'prix'=>15000, 'quantite'=>100,'seuil_alerte'=>20, 'cat'=>'Matériaux BTP',    'fourn'=>'CimentCam'],
            ['reference'=>'PEI-001','nom'=>'Peinture acrylique 4L blanche','prix'=>12000, 'quantite'=>30, 'seuil_alerte'=>5,  'cat'=>'Peinture',         'fourn'=>'PeinturePro'],
            ['reference'=>'MED-001','nom'=>'Tensiomètre électronique',     'prix'=>22000, 'quantite'=>10, 'seuil_alerte'=>2,  'cat'=>'Fournitures médicales','fourn'=>'MédiSupply'],
            ['reference'=>'MED-002','nom'=>'Stéthoscope professionnel',    'prix'=>35000, 'quantite'=>5,  'seuil_alerte'=>2,  'cat'=>'Fournitures médicales','fourn'=>'MédiSupply'],
            ['reference'=>'OPT-001','nom'=>'Lunettes de soleil UV400',     'prix'=>8500,  'quantite'=>25, 'seuil_alerte'=>5,  'cat'=>'Optique',          'fourn'=>'OptiqueVision'],
            ['reference'=>'BIJ-001','nom'=>'Bracelet argent 925',          'prix'=>25000, 'quantite'=>15, 'seuil_alerte'=>3,  'cat'=>'Montres & Bijoux', 'fourn'=>'BijouterieGold'],
            ['reference'=>'CLM-001','nom'=>'Climatiseur 1.5CV split',      'prix'=>350000,'quantite'=>5,  'seuil_alerte'=>1,  'cat'=>'Climatisation',    'fourn'=>'ClimaConfort'],
            ['reference'=>'SOL-001','nom'=>'Panneau solaire 200W monocristallin','prix'=>95000,'quantite'=>8,'seuil_alerte'=>2,'cat'=>'Énergie solaire', 'fourn'=>'SolaireCam'],
            ['reference'=>'TEL-003','nom'=>'Téléviseur LED 43 pouces 4K', 'prix'=>280000,'quantite'=>6,  'seuil_alerte'=>1,  'cat'=>'Téléviseurs',      'fourn'=>'TéléHome'],
            ['reference'=>'VEL-001','nom'=>'Vélo VTT 26 pouces aluminium', 'prix'=>120000,'quantite'=>4,  'seuil_alerte'=>1,  'cat'=>'Vélos & Trottinettes','fourn'=>'VéloCycle'],
            ['reference'=>'FIT-001','nom'=>'Haltères 10kg la paire',       'prix'=>18000, 'quantite'=>15, 'seuil_alerte'=>3,  'cat'=>'Fitness',          'fourn'=>'FitnessCam'],
            ['reference'=>'ART-001','nom'=>'Toile vierge 50x70cm',        'prix'=>4500,  'quantite'=>30, 'seuil_alerte'=>5,  'cat'=>'Arts & Artisanat', 'fourn'=>'ArtsAfricains'],
            ['reference'=>'PHO-001','nom'=>'Trépied photo aluminium',      'prix'=>28000, 'quantite'=>8,  'seuil_alerte'=>2,  'cat'=>'Photo & Vidéo',    'fourn'=>'PhotoEquip'],
        ];

        $prodsAjoutes = 0;
        foreach ($nouveauxProduits as $p) {
            if (!Produit::where('reference', $p['reference'])->exists()) {
                $cat   = $categories->where('nom', $p['cat'])->first();
                $fourn = $fournisseurs->where('nom', $p['fourn'])->first();
                Produit::create([
                    'reference'     => $p['reference'],
                    'nom'           => $p['nom'],
                    'description'   => 'Produit de la catégorie '.$p['cat'],
                    'prix'          => $p['prix'],
                    'quantite'      => $p['quantite'],
                    'seuil_alerte'  => $p['seuil_alerte'],
                    'categorie_id'  => $cat?->id,
                    'fournisseur_id'=> $fourn?->id,
                ]);
                $prodsAjoutes++;
            }
        }
        $this->command->info("✅ Produits ajoutés : $prodsAjoutes");

        // Recharge tous les produits et utilisateurs
        $tousLesProduits     = Produit::all();
        $tousLesUtilisateurs = Utilisateur::all();

        // ══════════════════════════════════════════════
        // 4. CODES-BARRES — 30 nouveaux
        // ══════════════════════════════════════════════
        $formats = ['EAN13','CODE128','QRCODE','UPC','CODE39'];
        $codesAjoutes = 0;

        // Prend les produits qui n'ont pas encore de code-barres
        $produitsAvecCodes = \App\Models\CodeBarre::pluck('produit_id')->toArray();
        $produitsSansCode  = $tousLesProduits->whereNotIn('id', $produitsAvecCodes);

        foreach ($produitsSansCode->take(30) as $i => $produit) {
            $format = $formats[$i % count($formats)];
            \App\Models\CodeBarre::create([
                'produit_id'      => $produit->id,
                'format'          => $format,
                'valeur'          => $produit->reference,
                'contenu_qr'      => $format === 'QRCODE'
                    ? json_encode(['nom'=>$produit->nom,'prix'=>$produit->prix,'ref'=>$produit->reference])
                    : null,
                'date_generation' => now()->subDays(rand(1, 60)),
                'chemin_image'    => null,
            ]);
            $codesAjoutes++;
        }
        $this->command->info("✅ Codes-barres ajoutés : $codesAjoutes");

        $tousLesCodes = \App\Models\CodeBarre::all();

        // ══════════════════════════════════════════════
        // 5. MOUVEMENTS DE STOCK — 30 nouveaux
        // ══════════════════════════════════════════════
        $types  = ['ENTREE','SORTIE','INVENTAIRE'];
        $motifs = [
            'ENTREE'     => ['Livraison fournisseur','Réapprovisionnement','Retour client','Transfert entrepôt','Commande urgente'],
            'SORTIE'     => ['Vente comptoir','Commande client','Casse','Don association','Consommation interne'],
            'INVENTAIRE' => ['Inventaire mensuel','Contrôle annuel','Vérification stock','Ajustement inventaire'],
        ];

        $mvtAjoutes = 0;
        $produitsList = $tousLesProduits->shuffle()->take(30);

        foreach ($produitsList as $i => $produit) {
            $type = $types[$i % count($types)];
            $qte  = rand(1, 15);
            $user = $tousLesUtilisateurs->random();

            MouvementStock::create([
                'type'           => $type,
                'quantite'       => $qte,
                'motif'          => $motifs[$type][array_rand($motifs[$type])],
                'date_mouvement' => now()->subDays(rand(0, 90))->subHours(rand(0, 23)),
                'produit_id'     => $produit->id,
                'utilisateur_id' => $user->id,
            ]);
            $mvtAjoutes++;
        }
        $this->command->info("✅ Mouvements de stock ajoutés : $mvtAjoutes");

        // ══════════════════════════════════════════════
        // 6. SCANS — 30 nouveaux
        // ══════════════════════════════════════════════
        $sources    = ['USB','WEBCAM','SMARTPHONE'];
        $scansAjoutes = 0;
        $codesList  = $tousLesCodes->shuffle()->take(30);

        foreach ($codesList as $i => $code) {
            $user = $tousLesUtilisateurs->random();
            Scan::create([
                'source'         => $sources[$i % count($sources)],
                'date_scan'      => now()->subDays(rand(0, 60))->subMinutes(rand(0, 59)),
                'produit_id'     => $code->produit_id,
                'utilisateur_id' => $user->id,
            ]);
            $scansAjoutes++;
        }
        $this->command->info("✅ Scans ajoutés : $scansAjoutes");

        // ══════════════════════════════════════════════
        // 7. IMPRESSIONS — 30 nouvelles
        // ══════════════════════════════════════════════
        $tailles  = ['3x2cm','5x3cm','7x4cm','10x5cm','8x6cm','4x2.5cm'];
        $couleurs = ['Noir/Blanc','Couleur','Bleu/Blanc','Rouge/Blanc','Noir/Jaune','Vert/Blanc'];
        $impAjoutes = 0;
        $codesListImp = $tousLesCodes->shuffle()->take(30);

        foreach ($codesListImp as $i => $code) {
            $user = $tousLesUtilisateurs->random();
            Impression::create([
                'nombre'          => rand(1, 100),
                'taille'          => $tailles[$i % count($tailles)],
                'couleur'         => $couleurs[$i % count($couleurs)],
                'date_impression' => now()->subDays(rand(0, 60))->subMinutes(rand(0, 59)),
                'code_barre_id'   => $code->id,
                'utilisateur_id'  => $user->id,
            ]);
            $impAjoutes++;
        }
        $this->command->info("✅ Impressions ajoutées : $impAjoutes");

        // ══════════════════════════════════════════════
        // RÉSUMÉ FINAL
        // ══════════════════════════════════════════════
        $this->command->info('');
        $this->command->info('🎉 Données ajoutées avec succès !');
        $this->command->info('');
        $this->command->table(
            ['Table', 'Total maintenant'],
            [
                ['categorie',       Categorie::count()],
                ['fournisseur',     Fournisseur::count()],
                ['produit',         Produit::count()],
                ['code_barre',      \App\Models\CodeBarre::count()],
                ['mouvement_stock', MouvementStock::count()],
                ['scan',            Scan::count()],
                ['impression',      Impression::count()],
                ['utilisateur',     Utilisateur::count()],
            ]
        );
    }
}