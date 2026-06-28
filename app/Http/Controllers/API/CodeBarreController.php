<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CodeBarre;
use App\Models\Produit;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class CodeBarreController extends Controller
{
    use ApiResponse;

    // GET /api/codes-barres
    public function index(): JsonResponse
    {
        $codes = CodeBarre::with('produit:id,nom,reference')->get();

        // Ajoute l'URL publique de chaque image
        $codes->each(function ($c) {
            $c->url_image = $c->chemin_image
                ? Storage::url($c->chemin_image)
                : null;
        });

        return $this->success($codes, 'Liste des codes-barres.');
    }

    // POST /api/codes-barres — génère un code-barres
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'produit_id' => 'required|exists:produit,id',
            'format'     => 'required|in:EAN13,CODE128,UPC,QRCODE,CODE39',
            'contenu_qr' => 'nullable|string',
        ]);

        $produit = Produit::findOrFail($request->produit_id);
        $valeur  = $produit->reference;

        // Génère l'image et récupère le chemin
        $cheminImage = $this->genererImage($valeur, $request->format, $request->contenu_qr);

        $codeBarre = CodeBarre::create([
            'produit_id'      => $produit->id,
            'format'          => $request->format,
            'valeur'          => $valeur,
            'contenu_qr'      => $request->contenu_qr,
            'date_generation' => now(),
            'chemin_image'    => $cheminImage,
        ]);

        $codeBarre->load('produit:id,nom,reference');
        $codeBarre->url_image = $cheminImage ? Storage::url($cheminImage) : null;

        return $this->created($codeBarre, 'Code-barres généré avec succès.');
    }

    // GET /api/codes-barres/{id}
    public function show(string $id): JsonResponse
    {
        $c    = CodeBarre::with('produit:id,nom,reference')->findOrFail($id);
        $data = $c->toArray();
        $data['url_image'] = $c->chemin_image ? Storage::url($c->chemin_image) : null;
        return $this->success($data);
    }

    // PUT — un code-barres ne se modifie pas
    public function update(Request $request, string $id): JsonResponse
    {
        return $this->error(
            'Un code-barres ne peut pas être modifié. Supprimez-le et régénérez-en un.',
            405
        );
    }

    // DELETE /api/codes-barres/{id}
    public function destroy(string $id): JsonResponse
    {
        $c = CodeBarre::findOrFail($id);

        // Supprime le fichier image du disque
        if ($c->chemin_image && Storage::exists('public/' . $c->chemin_image)) {
            Storage::delete('public/' . $c->chemin_image);
        }

        $c->delete();
        return $this->success(null, 'Code-barres supprimé avec succès.');
    }

    // GET /api/codes-barres/produit/{produitId}
    public function parProduit(string $produitId): JsonResponse
    {
        $produit = Produit::findOrFail($produitId);
        $codes   = CodeBarre::where('produit_id', $produitId)->get();

        $codes->each(fn($c) => $c->url_image = $c->chemin_image
            ? Storage::url($c->chemin_image)
            : null
        );

        return $this->success([
            'produit' => $produit->only(['id','nom','reference']),
            'codes'   => $codes,
        ], 'Codes-barres du produit.');
    }

    // ── Méthode privée : génère l'image PNG ─────────────────────────
    private function genererImage(string $valeur, string $format, ?string $contenuQr): ?string
    {
        try {
            $nomFichier = time() . '_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $valeur) . '_' . $format . '.png';
            $chemin     = 'public/codes-barres/' . $nomFichier;

            // S'assure que le dossier existe
            Storage::makeDirectory('public/codes-barres');

            if ($format === 'QRCODE') {
                // ── QR Code — endroid/qr-code v5 ──────────────────
                $contenu = $contenuQr ?? $valeur;
                $qrCode  = new QrCode($contenu);
                $qrCode->setSize(300);
                $qrCode->setMargin(10);

                $writer = new PngWriter();
                $result = $writer->write($qrCode);

                Storage::put($chemin, $result->getString());

            } else {
                // ── Codes-barres classiques — Picqer ──────────────
                $generator = new BarcodeGeneratorPNG();

                $type = match($format) {
                    'EAN13'   => BarcodeGeneratorPNG::TYPE_EAN_13,
                    'CODE128' => BarcodeGeneratorPNG::TYPE_CODE_128,
                    'UPC'     => BarcodeGeneratorPNG::TYPE_UPC_A,
                    'CODE39'  => BarcodeGeneratorPNG::TYPE_CODE_39,
                    default   => BarcodeGeneratorPNG::TYPE_CODE_128,
                };

                $imageData = $generator->getBarcode($valeur, $type, 3, 80);
                Storage::put($chemin, $imageData);
            }

            // Retourne le chemin relatif sans "public/"
            return str_replace('public/', '', $chemin);

        } catch (\Throwable $e) {
            // Log l'erreur sans planter la requête
            \Log::error('Erreur génération code-barres: ' . $e->getMessage());
            return null;
        }
    }
}
