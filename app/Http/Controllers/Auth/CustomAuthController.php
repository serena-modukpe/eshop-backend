<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\HistoriquesConnexions;
use App\Models\ProfilsUtilisateurs;
use App\Models\RefreshTokens;
use App\Models\Utilisateurs;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stevebauman\Location\Facades\Location;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class CustomAuthController extends Controller
{
    //

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            $success['status'] = false;
            $success['message'] = 'Validation Error.';
            $success['error'] = $validator->errors();
            return response()->json($success, 401);
        }

        // Rechercher l'utilisateur par email
        $user = Utilisateurs::where('email', $request->email)
            ->first();

        $admin = Utilisateurs::where('email', $request->email)
            ->whereHas('get_profil_utilisateur.get_profil', function ($query) {
                $query->whereIn('libelle', ['ADMIN', 'SUPERADMIN']);
            })
            ->first();

        if (!$user) {
            $success['status'] = false;
            $success['message'] = 'Email incorrect';
            return response()->json($success, 401);
        }

        $credentials = [
            'email' => $user->email,
            'password' => $request->password
        ];

        if (!$token = Auth::guard('utilisateurs')->attempt($credentials)) {
            $success['status'] = false;
            $success['message'] = 'Mot de passe incorrect';
            return response()->json($success, 401);
        }


        if ($user->verify == 0 || !$admin) {
            $success['status'] = false;
            $success['message'] = 'Vous n\'avez pas validé votre compte !';
            return response()->json($success, 401);
        }

        //$statut_actif = $user->get_statut->libelle;
        if (!$user->get_statut || $user->get_statut->libelle !== "ACTIF") {
            $success['status'] = false;
            $success['message'] = 'Votre compte est inactif !';
            return response()->json($success, 401);
        }

        // Récupérer l'adresse IP de l'utilisateur
        $ip = $request->ip();

        // Obtenir la localisation
        $location = Location::get($ip);

        $historiqueconnexion = new HistoriquesConnexions();
        $historiqueconnexion->setAttribute('action', "CONNEXION");
        $historiqueconnexion->setAttribute('last_activity', new \DateTime());
        $historiqueconnexion->setAttribute('last_connexion', new \DateTime());
        $historiqueconnexion->setAttribute('connexion_ip', $ip);
        $historiqueconnexion->setAttribute('connexion_location', $location ? "{$location->cityName}, {$location->countryName}, {$location->latitude}, {$location->longitude}" : null);
        $historiqueconnexion->setAttribute('connexion_type', $request->header('User-Agent'));
        $historiqueconnexion->setAttribute('created_at', new \DateTime());
        $historiqueconnexion->setAttribute('updated_at', new \DateTime());
        $historiqueconnexion->setAttribute('created_by', $user->id);
        $historiqueconnexion->save();

        //Génération du token
        $token = Auth::guard('utilisateurs')->user()->createToken('esh@2025')->accessToken;
        //$token = $user_compte->createToken('Token Name')->accessToken;
        $user->setAttribute("last_activity", Carbon::now());

        // Génération du refreshToken
        $refreshToken = RefreshTokens::createForUser(Auth::guard('utilisateurs')->user()->id)->token;

        // vérifier si first connexion est null
        if (!empty($user->first_connexion)) {
            $user->setAttribute("first_connexion", date("Y-m-d H:i:s"));
            $user->setAttribute("last_connexion", date("Y-m-d H:i:s"));
            $user->update();
        } else {
            $user->setAttribute("last_connexion", date("Y-m-d H:i:s"));
            $user->update();
        }



        return $this->respondWithToken($token, $refreshToken);
    }


    protected function respondWithToken($token, $refreshToken)
    {
        $user = Auth::guard('utilisateurs')->user();
        $profil = ProfilsUtilisateurs::join("profils", "profils.id", "=", "profils_utilisateurs.profil_id")
            ->where("utilisateur_id", $user->id)->with(["get_profil", "get_utilisateur"])
            ->get();

        // Récupérez les IDs des profils récupérés
        $profilIds = $profil->pluck("profil_id");


        $success['status'] = true;
        $success['message'] = 'Connexion réussie';
        $success['token'] = $token;
        $success['refreshToken'] = $refreshToken;
        $success['info'] = Utilisateurs::where("id", Auth::guard('utilisateurs')->user()->id)->first();
        $success['profil'] = $profil;

        return response()->json($success, 200);
    }

    public function refreshToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'refreshToken' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error.',
                'error' => $validator->errors()
            ], 401);
        }

        $refreshToken = $request->input('refreshToken');

        try {

            $refreshTokenData = RefreshTokens::where('token', $refreshToken)->first();

            if (!$refreshTokenData || !$refreshTokenData->isValid()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Refresh token invalide ou expiré'
                ], 401);
            }

            //$user = Auth::user();

            $user = Utilisateurs::find($refreshTokenData->user_id);
            $inactivityThreshold = Carbon::now()->subMinutes(env('INACTIVITY_LIFETIME') ?? 60); // Définir votre limite d'inactivité ici
            if ($user->last_activity <= $inactivityThreshold) {
                // Révoquer les jetons d'accès et de rafraîchissement de l'utilisateur
                $user->token() ? $user->token()->revoke() : '';

                RefreshTokens::where('user_id', $user->id)
                    ->where('token', $refreshToken)
                    ->update(['revoked' => true]);

                // Forcer la fin de la session
                Session::invalidate();

                return response()->json(['message' => 'Votre session a expiré en raison d\'inactivité. Veuillez vous reconnecter.'], 401);
            }

            $user->setAttribute("last_activity", Carbon::now());
            $user->save();

            $tokenResult = $user->createToken('cadc@2024');
            $accessToken = $tokenResult->accessToken;

            $refreshTokenData->revoked = true;
            $refreshTokenData->save();

            $newRefreshToken = RefreshTokens::createForUser($user->id)->token;

            return response()->json([
                'status' => true,
                'token' => $accessToken,
                'refreshToken' => $newRefreshToken
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Une erreur est survenue lors de la génération du nouveau token'
            ], 500);
        }
    }

    //Déconnexion
    public function logout(Request $request)
    {
        if (Auth::guard('api')->user()) {
            $request->user()->token()->revoke();

            $user = Auth::guard('api')->user();

            $historiqueconnexion = HistoriquesConnexions::where("created_by", $user->id)->latest()->first();

            if ($historiqueconnexion) {
                DB::table('historiques_connexions')
                    ->where('id', $historiqueconnexion->id)
                    ->update([
                        'last_activity' => now(),
                        'updated_at' => now(),
                    ]);
            }

            $success['status'] = true;
            $success['message'] = 'Déconnecté avec succès !';
            return response()->json($success, 200);
        }
        return response()->json("Un erreur s'est produite.", 400);
    }


    //Afficher la page de confirmation de mail
    public function mailConfirm($id)
    {
        if (empty($id)) {
            return view("home");
        }

        $user = Utilisateurs::where("id", $id)->first();
        if (!$user || $user->verify != 1 || empty($user->email_verified_at)) {
            return view("home");
        }

        return view("mail_confirm")->with("success", "Compte activé avec succès.");
    }

    /**
     * @unauthenticated
     */
    public function checkmailConfirmation($code_activation)
    {
        // vérifier si l'utilisateur existe et le code_email également
        $user = Utilisateurs::where('code_email', $code_activation)->orderBy('id', 'desc')->first();
        if (!empty($user)) { // si l'utilisateur existe on vérifier si le compte est déjà actif
            if (!empty($user->verify) && $user->verify == 1 && !empty($user->email_verified_at)) { // si le compte est déjà actif on send un message avec redirection sur la page public

                //$success['status'] = false;
                //$success['message'] = 'Votre compte est déjà actif. Vous pouvez vous connecter.';
                //return response()->json($success);
                return $this->mailConfirm($user->id); //redirect()->route("mail-confirm")->with("success", "Votre compte est déjà actif. Vous pouvez vous connecter.");
            } else { // sinon on active le compte
                $status = 1;
                $email_validation = date('Y-m-d H:i:s');
                //$user->setAttribute('status', $status);
                $user->setAttribute('verify', $status);
                $user->setAttribute('email_verified_at', $email_validation);
                $user->update();

                //$success['status'] = true;
                //$success['message'] = 'Compte activé avec succès.';
                return $this->mailConfirm($user->id); //redirect()->route("mailConfirm", $user->ref)->with("success", "Compte activé avec succès.");

                //return response()->json($success);
            }
        } else {

            $success['status'] = false;
            $success['message'] = 'Echec lors de la validation de votre compte.';
            return response()->json($success);
        }
    }
}
