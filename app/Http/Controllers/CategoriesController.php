<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoriesController extends Controller
{
    //

     /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Categories::orderBy('id', 'desc')->get();
        $success['status'] = true;
        $success['message'] = 'Succès !';
        $success['data'] = $data;
        return response()->json($success, 200);
    }

     /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        try {

            //$this->authorize('ADMIN-SUPERADMIN-GESTIONNAIRE');

            $request->validate([
                'libelle' => 'required|unique:categories,libelle|max:255',
            ]);

            $user = Auth::guard('api')->user();
            $langue = new Categories();
            $langue->setAttribute("libelle", $request->libelle);
            $langue->setAttribute("description", $request->description);
            $langue->setAttribute("created_by", $user->id);
            $langue->setAttribute('created_at', new \DateTime());
            $langue->save();

            $success['status'] = true;
            $success['message'] = 'Enregistrement effectué avec succès !';
            $success['data'] = $langue;
            return response()->json($success, 200);
        } catch (\Throwable $e) {
            $error['status'] = false;
            $error['message'] = 'Erreur lors de l\'enregistrement de la langue !';
            $error['data'] = $e->getMessage();
            return response()->json($error, 500);
        }
    }
}
