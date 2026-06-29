


<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CodeBarre;
use App\Models\Produit;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorPNG;

class CodeBarreController extends Controller
{
    use ApiResponse;

    // GET /api/codes-barres
public function index(): JsonResponse
{
    $codes = CodeBarre::select(
        'id','format','valeur','contenu_qr',
        'date_generation','chemin_image','produit_id','created_at'
    )->get();

    $data = $codes->map(function ($c) {
        $produit = Produit::select('id','nom','reference','prix','quantite','seuil_alerte')
                          ->find($c->produit_id);

        // Génère l'image en base64 à la volée
        $imageBase64 = null;
        $urlImage    = null;

        if ($c->chemin_image) {
            $cheminComplet = storage_path('app/public/' . $c->chemin_image);
            if (file_exists($cheminComplet)) {
                // Fichier existe → encode en base64
                $imageBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($cheminComplet));
                $urlImage    = url('storage/' . $c->chemin_image);
            } else {
                // Fichier manquant → regénère à la volée
                $imageBase64 = $this->genererBase64($c->valeur, $c->format, $c->contenu_qr);
            }
        }

        return [
            'id'              => $c->id,
            'format'          => $c->format,
            'valeur'          => $c->valeur,
            'contenu_qr'      => $c->contenu_qr,
            'date_generation' => $c->date_generation,
            'chemin_image'    => $c->chemin_image,
            'url_image'       => $urlImage,
            'image_base64'    => $imageBase64, // ← image encodée directement
            'produit_id'      => $c->produit_id,
            'produit'         => $produit,
            'created_at'      => $c->created_at,
        ];
    });

    return $this->success($data, 'Liste des codes-barres.');
}

// Génère l'image en base64 sans sauvegarder sur disque
private function genererBase64(string $valeur, string $format, ?string $contenuQr): ?string
{
    try {
        if ($format === 'QRCODE') {
            $contenu = $contenuQr ?? $valeur;
            $qrCode  = new \Endroid\QrCode\QrCode($contenu);
            if (method_exists($qrCode, 'setSize')) {
                $qrCode->setSize(300);
                $qrCode->setMargin(10);
            }
            $writer = new \Endroid\QrCode\Writer\PngWriter();
            $data   = $writer->write($qrCode)->getString();
        } else {
            $generator = new BarcodeGeneratorPNG();
            $type = match($format) {
                'EAN13'   => BarcodeGeneratorPNG::TYPE_EAN_13,
                'CODE128' => BarcodeGeneratorPNG::TYPE_CODE_128,
                'UPC'     => BarcodeGeneratorPNG::TYPE_UPC_A,
                'CODE39'  => BarcodeGeneratorPNG::TYPE_CODE_39,
                default   => BarcodeGeneratorPNG::TYPE_CODE_128,
            };
            $valeurCode = $valeur;
            if (in_array($format, ['EAN13','UPC'])) {
                $chiffres   = preg_replace('/[^0-9]/', '', $valeur);
                $valeurCode = str_pad(substr($chiffres, 0, 12), 12, '0', STR_PAD_LEFT);
            }
            $data = $generator->getBarcode($valeurCode, $type, 3, 80);
        }

        return 'data:image/png;base64,' . base64_encode($data);

    } catch (\Throwable $e) {
        \Log::error('Erreur base64: ' . $e->getMessage());
        return null;
    }
}

}