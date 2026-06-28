<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CodeBarre;
use App\Models\Produit;
use Picqer\Barcode\BarcodeGeneratorPNG;

class RegenerateBarcodesSeeder extends Seeder
{
    public function run(): void
    {
        $codes = CodeBarre::all();
        $this->command->info("Régénération de {$codes->count()} codes-barres...");

        $dossier = storage_path('app/public/codes-barres');
        if (!file_exists($dossier)) mkdir($dossier, 0755, true);

        $ok = 0; $erreurs = 0;

        foreach ($codes as $code) {
            try {
                $produit = Produit::find($code->produit_id);
                if (!$produit) continue;

                $nom    = time() . '_' . preg_replace('/[^A-Za-z0-9]/', '_', $code->valeur) . '_' . $code->format . '.png';
                $chemin = $dossier . DIRECTORY_SEPARATOR . $nom;

                if ($code->format === 'QRCODE') {
                    // Contenu enrichi du QR Code
                    $contenu = $code->contenu_qr ?? json_encode([
                        'id'          => $produit->id,
                        'nom'         => $produit->nom,
                        'reference'   => $produit->reference,
                        'prix'        => $produit->prix,
                        'description' => $produit->description,
                    ]);

                    $qrCode = new \Endroid\QrCode\QrCode($contenu);
                    if (method_exists($qrCode, 'setSize')) {
                        $qrCode->setSize(300);
                        $qrCode->setMargin(10);
                    }
                    $writer = new \Endroid\QrCode\Writer\PngWriter();
                    file_put_contents($chemin, $writer->write($qrCode)->getString());

                } else {
                    $generator = new BarcodeGeneratorPNG();
                    $type = match($code->format) {
                        'EAN13'   => BarcodeGeneratorPNG::TYPE_EAN_13,
                        'CODE128' => BarcodeGeneratorPNG::TYPE_CODE_128,
                        'UPC'     => BarcodeGeneratorPNG::TYPE_UPC_A,
                        'CODE39'  => BarcodeGeneratorPNG::TYPE_CODE_39,
                        default   => BarcodeGeneratorPNG::TYPE_CODE_128,
                    };

                    $valeur = $code->valeur;
                    if (in_array($code->format, ['EAN13','UPC'])) {
                        $chiffres = preg_replace('/[^0-9]/', '', $valeur);
                        $valeur   = str_pad(substr($chiffres, 0, 12), 12, '0', STR_PAD_LEFT);
                    }

                    file_put_contents($chemin, $generator->getBarcode($valeur, $type, 3, 80));
                }

                // Met à jour le chemin en base
                $code->update(['chemin_image' => 'codes-barres/' . $nom]);
                $ok++;

            } catch (\Throwable $e) {
                $this->command->error("Erreur code {$code->id}: " . $e->getMessage());
                $erreurs++;
            }
        }

        $this->command->info("✅ Régénérés : $ok | ❌ Erreurs : $erreurs");
    }
}