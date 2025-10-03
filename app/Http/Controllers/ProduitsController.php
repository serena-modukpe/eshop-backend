<?php

namespace App\Http\Controllers;

use App\Models\Produits;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProduitsController extends Controller
{
    //

    public function index()
{
    try {
        // Récupérer tous les produits avec leur catégorie et marque
        $produits = Produits::with(['categorie', 'marque', 'statut', 'get_created_by', 'get_updated_by'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Modifier le chemin de l'image pour que le front puisse l'afficher
        $produits->transform(function ($produit) {
            if ($produit->image) {
                // Génère l'URL complète publique
                $produit->image_url = url('storage/' . $produit->image);
            } else {
                $produit->image_url = null;
            }
            return $produit;
        });

        return response()->json([
            'status' => true,
            'message' => 'Liste des produits récupérée avec succès',
            'data' => $produits
        ], 200);

    } catch (\Throwable $e) {
        return response()->json([
            'status' => false,
            'message' => 'Erreur lors de la récupération des produits',
            'data' => $e->getMessage()
        ], 500);
    }
}



    public function store(Request $request)
    {
        try {

            //$this->authorize('ADMIN-SUPERADMIN-GESTIONNAIRE');

            $request->validate([
                'title' => 'required|unique:produits,title|max:255',
                'prix_produit' => 'required',
                'stock' => 'required',
                'categorie_id' => 'required|exists:categories,id',
                'marque_id' => 'required|exists:marques,id',
                'statut_id' => 'required|exists:statuts,id',
                'image' => 'sometimes|image|mimes:jpeg,jpg,png,webp|max:5120', // max 5MB

            ]);

            $user = Auth::guard('api')->user();
            $image = $this->uploadImage($request->file('image'));

            $produit = new Produits();
            $produit->setAttribute("title", $request->title);
            $produit->setAttribute("title2", $request->title2);
            $produit->setAttribute("description", $request->description);
            $produit->setAttribute("prix_produit", $request->prix_produit);
            $produit->setAttribute("stock", $request->stock);
            $produit->setAttribute("categorie_id", $request->categorie_id);
            $produit->setAttribute("marque_id", $request->marque_id);
            $produit->setAttribute("statut_id", $request->statut_id);
            if ($image) {
                $produit->setAttribute('image', $image);
            }
            $produit->setAttribute("created_by", $user->id);
            $produit->setAttribute('created_at', new \DateTime());
            $produit->save();

            $success['status'] = true;
            $success['message'] = 'Enregistrement effectué avec succès !';
            $success['data'] = $produit;
            return response()->json($success, 200);
        } catch (\Throwable $e) {
            $error['status'] = false;
            $error['message'] = 'Erreur lors de l\'enregistrement de la langue !';
            $error['data'] = $e->getMessage();
            return response()->json($error, 500);
        }
    }

   protected function uploadImage($image)
    {
        if (!$image) return null;

        $allowedfileExtension = ['jpeg', 'jpg', 'webp', 'png'];
        $extension_image = $image->getClientOriginalExtension();

        if (!in_array(strtolower($extension_image), $allowedfileExtension)) {
            return response()->json([
                'status' => false,
                'message' => 'Format du document interdit'
            ], 500);
        }

        if ($image->getSize() > 5 * 1024 * 1024) { // 5 Mo
            return response()->json([
                'status' => false,
                'message' => 'La taille du document ne doit pas dépasser 5 Mo.'
            ], 500);
        }

        $name_image = "produit_image_" . date('Ymd-His') . '.' . $extension_image;

        // Stocke dans storage/app/public/photos
        $image->storeAs('photos', $name_image, 'fichiers');

        return "photos/$name_image"; // chemin relatif à storage/app/public
    }


}
