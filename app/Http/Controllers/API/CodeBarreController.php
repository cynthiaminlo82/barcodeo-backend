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

            $urlImage = null;
            if ($c->chemin_image) {
                $urlImage = url('storage/' . $c->chemin_image);
            }

            return [
                'id'              => $c->id,
                'format'          => $c->format,
                'valeur'          => $c->valeur,
                'contenu_qr'      => $c->contenu_qr,
                'date_generation' => $c->date_generation,
                'chemin_image'    => $c->chemin_image,
                'url_image'       => $urlImage,
                'produit_id'      => $c->produit_id,
                'produit'         => $produit,
                'created_at'      => $c->created_at,
            ];
        });

        return $this->success($data, 'Liste des codes-barres.');
    }

    // POST /api/codes-barres
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'produit_id' => 'required|exists:produit,id',
            'format'     => 'required|in:EAN13,CODE128,UPC,QRCODE,CODE39',
            'contenu_qr' => 'nullable|string',
        ]);

        $produit     = Produit::findOrFail($request->produit_id);
        $valeur      = $produit->reference;
        $cheminImage = $this->genererImage($valeur, $request->format, $request->contenu_qr);

        $code = CodeBarre::create([
            'produit_id'      => $produit->id,
            'format'          => $request->format,
            'valeur'          => $valeur,
            'contenu_qr'      => $request->contenu_qr,
            'date_generation' => now(),
            'chemin_image'    => $cheminImage,
        ]);

        $urlImage = $cheminImage ? url('storage/' . $cheminImage) : null;

        return $this->created([
            'id'        => $code->id,
            'format'    => $code->format,
            'valeur'    => $code->valeur,
            'url_image' => $urlImage,
            'produit'   => [
                'id'        => $produit->id,
                'nom'       => $produit->nom,
                'reference' => $produit->reference,
                'prix'      => $produit->prix,
            ],
        ], 'Code-barres généré avec succès.');
    }

    // GET /api/codes-barres/{id}
    public function show(string $id): JsonResponse
    {
        $c       = CodeBarre::findOrFail($id);
        $produit = Produit::select('id','nom','reference','prix','quantite')
                          ->find($c->produit_id);

        $urlImage = $c->chemin_image ? url('storage/' . $c->chemin_image) : null;

        return $this->success([
            'id'        => $c->id,
            'format'    => $c->format,
            'valeur'    => $c->valeur,
            'url_image' => $urlImage,
            'produit'   => $produit,
        ]);
    }

    // PUT — non modifiable
    public function update(Request $request, string $id): JsonResponse
    {
        return $this->error('Un code-barres ne peut pas être modifié.', 405);
    }

    // DELETE /api/codes-barres/{id}
    public function destroy(string $id): JsonResponse
    {
        $c = CodeBarre::findOrFail($id);

        if ($c->chemin_image) {
            $cheminComplet = storage_path('app/public/' . $c->chemin_image);
            if (file_exists($cheminComplet)) {
                unlink($cheminComplet);
            }
        }

        $c->delete();
        return $this->success(null, 'Code-barres supprimé.');
    }

    // GET /api/codes-barres/produit/{produitId}
    public function parProduit(string $produitId): JsonResponse
    {
        $produit = Produit::select('id','nom','reference')->findOrFail($produitId);
        $codes   = CodeBarre::select('id','format','valeur','chemin_image','created_at')
                            ->where('produit_id', $produitId)
                            ->get();

        $codes = $codes->map(function ($c) {
            return [
                'id'        => $c->id,
                'format'    => $c->format,
                'valeur'    => $c->valeur,
                'url_image' => $c->chemin_image ? url('storage/' . $c->chemin_image) : null,
                'created_at'=> $c->created_at,
            ];
        });

        return $this->success([
            'produit' => $produit,
            'codes'   => $codes,
        ]);
    }

    // ── Génération de l'image ────────────────────────────────────
    private function genererImage(string $valeur, string $format, ?string $contenuQr): ?string
    {
        try {
            $dossier = storage_path('app/public/codes-barres');
            if (!file_exists($dossier)) {
                mkdir($dossier, 0755, true);
            }

            $nom    = time() . '_' . preg_replace('/[^A-Za-z0-9]/', '_', $valeur) . '_' . $format . '.png';
            $chemin = $dossier . DIRECTORY_SEPARATOR . $nom;

            if ($format === 'QRCODE') {
                $contenu = $contenuQr ?? $valeur;
                $qrCode  = new \Endroid\QrCode\QrCode($contenu);

                if (method_exists($qrCode, 'setSize')) {
                    $qrCode->setSize(300);
                    $qrCode->setMargin(10);
                }

                $writer = new \Endroid\QrCode\Writer\PngWriter();
                $result = $writer->write($qrCode);
                file_put_contents($chemin, $result->getString());

            } else {
                $generator = new BarcodeGeneratorPNG();

                $type = match($format) {
                    'EAN13'   => BarcodeGeneratorPNG::TYPE_EAN_13,
                    'CODE128' => BarcodeGeneratorPNG::TYPE_CODE_128,
                    'UPC'     => BarcodeGeneratorPNG::TYPE_UPC_A,
                    'CODE39'  => BarcodeGeneratorPNG::TYPE_CODE_39,
                    default   => BarcodeGeneratorPNG::TYPE_CODE_128,
                };

                // EAN13 et UPC nécessitent exactement 12 chiffres
                $valeurCode = $valeur;
                if (in_array($format, ['EAN13', 'UPC'])) {
                    $chiffres   = preg_replace('/[^0-9]/', '', $valeur);
                    $valeurCode = str_pad(substr($chiffres, 0, 12), 12, '0', STR_PAD_LEFT);
                }

                $imageData = $generator->getBarcode($valeurCode, $type, 3, 80);
                file_put_contents($chemin, $imageData);
            }

            if (!file_exists($chemin) || filesize($chemin) === 0) {
                throw new \Exception('Image vide ou non créée.');
            }

            return 'codes-barres/' . $nom;

        } catch (\Throwable $e) {
            \Log::error('Erreur génération [' . $format . ']: ' . $e->getMessage());
            return null;
        }
    }
}