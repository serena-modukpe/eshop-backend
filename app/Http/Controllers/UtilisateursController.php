<?php

namespace App\Http\Controllers;

use App\Mail\NotificationNewCompte;
use App\Models\Utilisateurs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\ProfilsUtilisateurs;
use App\Models\Statuts;
use Validator;

class UtilisateursController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $this->authorize('SUPERADMINN');
        $data = Utilisateurs::with(["get_statut", "get_profil_utilisateur.get_profil", "get_created_by", "get_updated_by"])->orderBy('id', 'desc')->get();
        $success['status'] = true;
        $success['message'] = 'Succès !';
        $success['data'] = $data;
        return response()->json($success, 200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function utilisateur_store(Request $request)
    {
        //
        $user = auth()->user();

        if (!$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé',
            ], 403);
        }
        try {

            DB::beginTransaction();

            $user = Auth::guard('api')->user();

            $validator = Validator::make($request->all(), [
                    'nom' => 'required|string|max:255',
                    'prenoms' => 'required|string|max:255',
                    'email' => 'required|unique:utilisateurs',
                    'password' => 'required',
                    'telephone' => 'required',
                    'ville' => 'required',
                ]);

                if ($validator->fails()) {
                    $success['status'] = false;
                    $success['message'] = 'Validation Error.';
                    $success['error'] = $validator->errors();
                    return response()->json($success, 412);
                }

            $code_email =  sha1(time());
            $utilisateur = new Utilisateurs();
            $utilisateur->setAttribute('nom', trim($request->nom));
            $utilisateur->setAttribute('prenoms', trim($request->prenoms));
            $utilisateur->setAttribute('email', $request->email);
            $utilisateur->setAttribute('telephone', $request->telephone);
            $utilisateur->setAttribute('code_email', $code_email);
            $utilisateur->setAttribute('password', Hash::make($request->password));
            $utilisateur->setAttribute('ville', $request->ville);
            if (!empty($request->verify)) {
                $utilisateur->setAttribute('verify', $request->verify);
            }
            $utilisateur->setAttribute('statut_id', 1);
            $utilisateur->setAttribute('created_by', $user->id);
            $utilisateur->setAttribute('created_at', new \DateTime());
            $utilisateur->save();

            $profil_ids = $request->profil_id;

            foreach ($profil_ids as $profil_id) {
                ProfilsUtilisateurs::create([
                    'utilisateur_id' => $utilisateur->id,
                    'profil_id' => $profil_id
                ]);
            }

            // envoie de mail
            // send mail for user after registration
            // générer code activation de compte
            $name = $request->prenoms . " " . $request->nom;
            $contenu = [
                'nom_prenoms' => $name,
                'email' => $request->email,
                'mot_de_passe' => $request->password,
                'telephone' => $request->telephone_primaire,
                'subject' => 'Nouveau compte',
                'code_activation' => $utilisateur->code_email,
            ];
            DB::commit();
            //return dd($contenu);
            try {
                $email = $request->email;
                Mail::to($email)->bcc(env('MAIL_FROM_ADDRESS'))->send(new NotificationNewCompte($contenu));

                $success['status'] = true;
                $success['message'] = 'Enregistrement effectué avec succès. Un mail a été envoyé et contient les informations de connexion de l\'utilisateur.';
                $success['data'] = $utilisateur;
                return response()->json($success, 200);
            } catch (\Throwable $th) {

                $success['status'] = false;
                $success['message'] = 'Enregistrement effectué avec succès. Echec d\'envoie des informations de connexion par mail. Bien vouloir contacter l\'administrateur.';
                $success['error'] = $th->getMessage();
                $success['data'] = $utilisateur;
                return response()->json($success, 200);
            }
        } catch (\Throwable $th) {
            DB::rollback();

            $success['status'] = false;
            $success['error'] = $th->getMessage();
            $success['message'] = 'Erreur lors de l\'enregistrement de l\'utilisateur';
            return response()->json($success, 500);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
