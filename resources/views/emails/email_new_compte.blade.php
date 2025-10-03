<!-- inc footer -->
@include('emails.inc_head')
<!-- end footer -->

<!-- body content -->
<p>Bonjour cher(e) {{ $contenu['nom_prenoms'] }},<br><br>
    Bienvenue sur <a href="{{ env("URL_PROD") }}" style="color: #f42c37; text-decoration: underline;">Eshop Commerce le site de vente des instruments électroniques</a>.
</p>
<p>Nous vous informons que votre compte a été créé avec succès.</p>
Pour activer votre compte, veuillez cliquer sur ce code : <b> <a
        href="{{ route('cn.checkmailActivation', $contenu['code_activation']) }}"
        style="text-decoration: none;">{{ $contenu['code_activation'] }}</a></b> <br>
<p>PS : Code d'activation valable pour 72h </p>
<p>Veuillez trouver ci-dessous vos paramètres de connexion :</p>
<b>Nom d'utilisateur :</b> {{ $contenu['email'] }} <br>
<b>Mot de passe :</b> {{ $contenu['mot_de_passe'] }} <br>
<p>Nous vous recommandons de changer votre mot de passe dès que vous aurez activé votre compte.</p>

<p>Nous vous remercions de votre confiance et de votre fidélité.
</p>

<!-- end body content -->

<!-- inc footer -->
@include('emails.inc_footer')
<!-- end footer -->
