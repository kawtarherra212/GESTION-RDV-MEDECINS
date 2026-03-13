<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #3b82f6; color: white; padding: 20px; text-align: center; }
        .content { background-color: #f9fafb; padding: 30px; border: 1px solid #e5e7eb; }
        .button { background-color: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; display: inline-block; }
    </style>
</head>
<body>
    <div class="header"><h1>MediCare</h1></div>
    <div class="content">
        <h2>Bonjour {{ $patientName }},</h2>
        <p>Votre rendez-vous a été confirmé !</p>
        <p><strong>Médecin :</strong> Dr. {{ $doctorName }}</p>
        <p><strong>Date :</strong> {{ $date }} à {{ $time }}</p>
        <a href="{{ url('/dashboard') }}" class="button">Voir mes rendez-vous</a>
    </div>
</body>
</html>