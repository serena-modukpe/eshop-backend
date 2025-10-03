<!-- inc header -->
@include('emails.inc_head')
<!-- end header -->
<!-- body content -->

<div class="content" style="padding: 30px;font-size: 1em; line-height: 1.6; text-align: justify;">
    <p>Bonjour Mr/Mme {{ $contenu['nom_prenoms']}},<br />


        Bienvenue sur Eshop Commerce</a>.
    </p>
    <p>Nous vous informons que votre compte a été créé avec succès.</p>
    Pour activer votre compte, <a
        href="{{ route('cn.checkmailActivation', $contenu['code_activation']) }}"
        style="color:#f42c37">
        veuillez cliquer ici.
    </a>
    <p>PS : Code d'activation valable pour 72h </p>
    <p>Veuillez trouver ci-dessous vos paramètres de connexion :</p>
    <b>Email : </b>{{ $contenu['email'] }}
    <br>
    {{-- <b>Mot de passe : </b>{{ $contenu['show_password'] }} --}}

    @if ($contenu['show_password'] == 1)
        <b>Mot de passe : </b>{{ $contenu['mot_de_passe'] }}

    @endif

    <p>Nous vous remercions de votre confiance et de votre fidélité.
    </p>
</div>

<!-- inc footer -->
@include('emails.inc_footer')
<!-- end footer -->
