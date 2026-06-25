<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CodeBarre;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

// Librairie codes-barres classiques (EAN13, CODE128, etc.)
use Picqer\Barcode\BarcodeGeneratorPNG;

// Librairie QR Code v6 — nouvelle syntaxe
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;

class CodeBarreController extends Controller
{
    // GET /api/codes-barres → liste tous les codes-barres
    public function index(): JsonResponse
    {
        $codes = CodeBarre::with('produit')->get();

        $codes->transform(function ($code) {
            // On ajoute l'URL publique de l'image
            $code->url_image = Storage::url($code->chemin_image);
            return $code;
        });

        return response()->json($codes, 200);
    }

    // POST /api/codes-barres → génère un nouveau code-barres
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'produit_id' => 'required|exists:produit,id',
            'format'     => 'required|in:EAN13,CODE128,UPC,QRCODE,CODE39',
            'contenu_qr' => 'nullable|string',
        ]);

        // Récupère le produit
        $produit = Produit::findOrFail($request->produit_id);

        // La valeur encodée = référence du produit
        $valeur = $produit->reference;

        // Génère l'image
        $cheminImage = $this->genererImage(
            $valeur,
            $request->format,
            $request->contenu_qr
        );

        // Enregistre en base
        $codeBarre = CodeBarre::create([
            'produit_id'      => $produit->id,
            'format'          => $request->format,
            'valeur'          => $valeur,
            'contenu_qr'      => $request->contenu_qr,
            'date_generation' => now(),
            'chemin_image'    => $cheminImage,
        ]);

        $codeBarre->load('produit');
        $codeBarre->url_image = Storage::url($cheminImage);

        return response()->json($codeBarre, 201);
    }

    // GET /api/codes-barres/1 → détail
    public function show(string $id): JsonResponse
    {
        $codeBarre = CodeBarre::with(['produit', 'impressions'])->findOrFail($id);
        $data = $codeBarre->toArray();
        $data['url_image'] = Storage::url($codeBarre->chemin_image);
        return response()->json($data, 200);
    }

    // PUT → non applicable pour un code-barres
    public function update(Request $request, string $id): JsonResponse
    {
        return response()->json([
            'message' => 'Un code-barres ne peut pas être modifié. Supprimez-le et régénérez-en un.',
        ], 405);
    }

    // DELETE /api/codes-barres/1 → supprime
    public function destroy(string $id): JsonResponse
    {
        $codeBarre = CodeBarre::findOrFail($id);

        if ($codeBarre->chemin_image) {
            Storage::delete('public/' . $codeBarre->chemin_image);
        }

        $codeBarre->delete();
        return response()->json(['message' => 'Code-barres supprimé avec succès.'], 200);
    }

    // GET /api/codes-barres/produit/{id} → tous les codes d'un produit
    public function parProduit(string $produitId): JsonResponse
    {
        $produit = Produit::findOrFail($produitId);
        $codes   = CodeBarre::where('produit_id', $produitId)->get();

        $codes->transform(function ($code) {
            $code->url_image = Storage::url($code->chemin_image);
            return $code;
        });

        return response()->json([
            'produit' => $produit,
            'codes'   => $codes,
        ], 200);
    }

    // ── Méthode privée : génère l'image ─────────────────────────
    private function genererImage(
        string $valeur,
        string $format,
        ?string $contenuQr
    ): string {
        // Nom de fichier unique
        $nomFichier = time() . '_' . $valeur . '_' . $format . '.png';
        $chemin     = 'public/codes-barres/' . $nomFichier;

        if ($format === 'QRCODE') {
            // ── QR Code (syntaxe endroid v6) ─────────────────────
            $contenu = $contenuQr ?? $valeur;

            // On crée le QR Code avec le constructeur (plus de ::create())
            $qrCode = new QrCode(
                data: $contenu,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::Low,
                size: 300,
                margin: 10,
                roundBlockSizeMode: RoundBlockSizeMode::Margin,
                foregroundColor: new Color(0, 0, 0),
                backgroundColor: new Color(255, 255, 255)
            );

            // On écrit le QR Code en PNG
            $writer = new PngWriter();
            $result = $writer->write($qrCode);

            // On sauvegarde
            Storage::put($chemin, $result->getString());

        } else {
            // ── Codes-barres classiques ───────────────────────────
            $generator = new BarcodeGeneratorPNG();

            // On récupère le type via la classe directement (pas via instance)
            // Cela évite les erreurs "protected visibility" d'Intelephense
            $type = match($format) {
                'EAN13'   => BarcodeGeneratorPNG::TYPE_EAN_13,
                'CODE128' => BarcodeGeneratorPNG::TYPE_CODE_128,
                'UPC'     => BarcodeGeneratorPNG::TYPE_UPC_A,
                'CODE39'  => BarcodeGeneratorPNG::TYPE_CODE_39,
                default   => BarcodeGeneratorPNG::TYPE_CODE_128,
            };

            // Génère les données binaires de l'image
            // getBarcode(valeur, type, largeurBarre, hauteur)
            $imageData = $generator->getBarcode($valeur, $type, 3, 80);

            // Sauvegarde
            Storage::put($chemin, $imageData);
        }

        // Retourne le chemin sans "public/" pour la base de données
        return str_replace('public/', '', $chemin);
    }
}