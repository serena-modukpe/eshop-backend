<?php

namespace App\Http\Middleware;

use App\Models\RefreshToken;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;


class InactivityCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $inactivityThreshold = Carbon::now()->subMinutes(env('INACTIVITY_LIFETIME') ?? 60); // Définir votre limite d'inactivité ici (30 minutes dans cet exemple)

            if ($user->last_activity <= $inactivityThreshold) {
                // Révoquer les jetons d'accès et de rafraîchissement de l'utilisateur
                $user->token()->revoke();

                // Révoquer le refreshToken utilisé actuellement
                $refreshToken = $request->header('Authorization');
                if ($refreshToken) {
                    $refreshToken = str_replace('Bearer ', '', $refreshToken);

                    RefreshToken::where('user_id', $user->id)
                        ->where('token', $refreshToken)
                        ->update(['revoked' => true]);
                }

                // Forcer la fin de la session
                Session::invalidate();

                return response()->json(['message' => 'Votre session a expiré en raison d\'inactivité. Veuillez vous reconnecter.'], 401);
            }

            $user->setAttribute("last_activity", Carbon::now());
            $user->save();
        }

        return $next($request);
    }
}
