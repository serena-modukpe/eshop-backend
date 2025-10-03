<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation d'Email - Centre Nonvignon </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-yellow: #FFe3ce;
            --lime-green: #32CD32;
            --soft-background: #f4f4f4;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--soft-background);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .confirmation-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            padding: 40px;
            text-align: center;
            border: 2px solid transparent;
            background-clip: padding-box;
            position: relative;
            overflow: hidden;
        }

        .confirmation-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                var(--primary-yellow),
                var(--lime-green)
            );
            transform: rotate(-45deg);
            z-index: -1;
            opacity: 0.1;
        }

        .icon-container {
            width: 120px;
            height: 120px;
            background: linear-gradient(
                135deg,
                var(--primary-yellow),
                var(--lime-green)
            );
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .icon-container i {
            color: white;
            font-size: 60px;
        }

        .btn-access {
            background: linear-gradient(
                to right,
                var(--primary-yellow),
                var(--lime-green)
            );
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-access:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 14px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>

    <div class="confirmation-container">
        <div class="row">

        </div>
        <div class="icon-container">
            <img src="{{asset("logo-removebg.png")}}" alt="Logo Centre Nonvignon" style="width: 120px; height: 120px;">
        </div>

        <h2 class="mb-4">Email Confirmé avec Succès !</h2>

        <p class="mb-4 text-muted">
            Votre adresse email a été vérifiée. Vous pouvez maintenant accéder à votre espace personnel sur la plateforme du Centre Nonvignon.
        </p>

        <a href="{{ env("URL_PROD", "https://pcsa.centrenonvignon.com") }}" class="btn btn-access">
            Accéder à la Plateforme
        </a>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
</body>
</html>
