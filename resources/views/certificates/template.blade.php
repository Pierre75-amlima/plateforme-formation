<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificat de Réussite</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
        }

        .certificate-container {
            width: 800px;
            height: 600px;
            margin: 50px auto;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .certificate-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            opacity: 0.1;
        }

        .certificate-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .certificate-header {
            margin-bottom: 30px;
        }

        .certificate-title {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .certificate-subtitle {
            font-size: 24px;
            opacity: 0.9;
        }

        .certificate-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .certificate-text {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .recipient-name {
            font-size: 36px;
            font-weight: bold;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .course-name {
            font-size: 24px;
            font-style: italic;
            margin-bottom: 20px;
        }

        .certificate-details {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            font-size: 14px;
        }

        .certificate-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid rgba(255, 255, 255, 0.3);
        }

        .certificate-signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .signature {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            border-bottom: 1px solid white;
            margin-bottom: 10px;
            height: 40px;
        }

        .signature-title {
            font-size: 12px;
            opacity: 0.8;
        }

        .certificate-number {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 12px;
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="certificate-number">
            N° {{ $certificat->certificate_number }}
        </div>

        <div class="certificate-content">
            <div class="certificate-header">
                <div class="certificate-title">CERTIFICAT</div>
                <div class="certificate-subtitle">DE RÉUSSITE</div>
            </div>

            <div class="certificate-body">
                <div class="certificate-text">
                    Le présent certificat atteste que
                </div>

                <div class="recipient-name">
                    {{ $user->nom }} {{ $user->prenom }}
                </div>

                <div class="certificate-text">
                    a successfully complété le cours
                </div>

                <div class="course-name">
                    "{{ $cour->titre }}"
                </div>

                <div class="certificate-text">
                    avec un score de <strong>{{ round($certificat->score_obtenu, 1) }}%</strong>
                </div>
            </div>

            <div class="certificate-details">
                <div>
                    <strong>Date d'émission:</strong><br>
                    {{ $certificat->date_emission->format('d/m/Y') }}
                </div>
                <div>
                    <strong>Durée de formation:</strong><br>
                    {{ $certificat->duree_formation }} heures
                </div>
                <div>
                    <strong>Score obtenu:</strong><br>
                    {{ round($certificat->score_obtenu, 1) }}%
                </div>
            </div>

            <div class="certificate-footer">
                <div class="certificate-signatures">
                    <div class="signature">
                        <div class="signature-line"></div>
                        <div class="signature-title">Directeur Académique</div>
                    </div>
                    <div class="signature">
                        <div class="signature-line"></div>
                        <div class="signature-title">Formateur</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
