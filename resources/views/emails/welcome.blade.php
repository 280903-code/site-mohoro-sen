<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue au CEMS</title>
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
            background: linear-gradient(135deg, #1e40af, #16a34a);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
        }
        .footer {
            background: #1e40af;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 0 0 10px 10px;
        }
        .button {
            display: inline-block;
            background: #16a34a;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .highlight {
            color: #1e40af;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎓 Bienvenue au CEMS</h1>
        <p>Consortium des Étudiants Mohorois au Sénégal</p>
    </div>

    <div class="content">
        <p>Cher/Chère <span class="highlight">{{ $user->name }}</span>,</p>

        <p>Nous sommes ravis de vous accueillir au sein du Consortium des Étudiants Mohorois au Sénégal (CEMS) ! Votre inscription a été confirmée avec succès.</p>

        <p>Le CEMS est une association dynamique dédiée à soutenir les étudiants mohorois dans leur parcours académique et professionnel. En tant que membre, vous aurez accès à :</p>

        <ul>
            <li>📚 Des programmes de tutorat et de soutien académique</li>
            <li>🤝 Un réseau de solidarité et d'entraide mutuelle</li>
            <li>🎯 Des ateliers de développement professionnel</li>
            <li>📢 Des informations sur les opportunités académiques</li>
            <li>🌟 Des événements et activités culturelles</li>
        </ul>

        <p>Votre compte est maintenant actif et vous pouvez vous connecter pour accéder à toutes les fonctionnalités de notre plateforme.</p>

        <div style="text-align: center;">
            <a href="{{ route('login') }}" class="button">Me Connecter</a>
        </div>

        <p><strong>Vos informations de connexion :</strong></p>
        <p>Email : {{ $user->email }}<br>
        Mot de passe : Celui que vous avez choisi lors de l'inscription</p>

        <p>N'hésitez pas à nous contacter si vous avez des questions ou besoin d'assistance.</p>

        <p>Cordialement,<br>
        L'équipe du CEMS</p>
    </div>

    <div class="footer">
        <p><strong>CEMS - Consortium des Étudiants Mohorois au Sénégal</strong></p>
        <p>Email: info@cems.sn | Téléphone: +221 33 000 00 00</p>
        <p>© {{ date('Y') }} CEMS. Tous droits réservés.</p>
    </div>
</body>
</html>
