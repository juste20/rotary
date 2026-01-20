<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nouvelle réunion</title>
</head>
<body>
    <h2>Nouvelle réunion programmée</h2>
    <p>Bonjour,</p>
    <p>Une nouvelle réunion a été créée :</p>

    <ul>
        <li>Type : {{ $protocole->type === 'statutaire' ? 'Réunion statutaire' : 'Assemblée de club' }}</li>
        <li>Date : {{ \Carbon\Carbon::parse($protocole->date)->format('d/m/Y') }}</li>
        <li>Heure prévue : {{ $protocole->planned_time ?? '-' }}</li>
        <li>Lieu : {{ $protocole->location ?? '-' }}</li>
        <li>Description : {{ $protocole->description ?? '-' }}</li>
    </ul>

    <p>Merci de prendre note de cette réunion.</p>
</body>
</html>
