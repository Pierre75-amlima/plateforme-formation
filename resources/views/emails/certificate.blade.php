<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificat de Réussite</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            max-width: 150px;
            height: auto;
        }
        .certificate-content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .congratulations {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
        }
        .certificate-details {
            margin: 20px 0;
        }
        .certificate-details p {
            margin: 10px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #666;
        }
        .download-btn {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ asset('images/agrivision_logo.png') }}" alt="Logo Agrivision Academy" class="logo">
        <h1>Agrivision Academy</h1>
    </div>

    <div class="certificate-content">
        <div class="congratulations">
            🎉 Félicitations !
        </div>

        <p>Cher(e) {{ $user->nom }} {{ $user->prenom }},</p>

        <p>Nous sommes ravis de vous informer que vous avez successfully complété le cours <strong>"{{ $cour->titre }}"</strong> avec un score de <strong>{{ round($certificat->score_obtenu, 1) }}%</strong>.</p>

        <div class="certificate-details">
            <h3>Détails du certificat :</h3>
            <p><strong>Numéro du certificat :</strong> {{ $certificat->certificate_number }}</p>
            <p><strong>Date d'émission :</strong> {{ $certificat->date_emission->format('d/m/Y') }}</p>
            <p><strong>Durée de formation :</strong> {{ $certificat->duree_formation }} heures</p>
            <p><strong>Score obtenu :</strong> {{ round($certificat->score_obtenu, 1) }}%</p>
        </div>

        <p>Votre certificat est attaché à cet email. Vous pouvez également le télécharger depuis votre tableau de bord à tout moment.</p>

        <div style="text-align: center;">
            <a href="{{ route('dashboard') }}" class="download-btn">Accéder à mon tableau de bord</a>
        </div>
    </div>

    <div class="footer">
        <p>Cette certification atteste de vos compétences acquises sur la plateforme Agrivision Academy.</p>
        <p>Pour toute vérification, contactez-nous à : contact@agrivision-academy.com</p>
    </div>
</body>
</html>
