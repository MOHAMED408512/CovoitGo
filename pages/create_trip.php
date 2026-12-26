<?php
session_start();

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Publier un trajet - CovoitGo</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

    <?php require_once __DIR__ . '/../config/header.php'; ?>

    <main class="max-w-md mx-auto p-6">
        <a href="../index.php" class="text-blue-600 underline">← Accueil</a>
        <h1 class="text-2xl font-bold my-4">Publier un trajet</h1>

        <?php if (!empty($_SESSION['error'])): ?>
            <p class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="../traitements/create_trip_action.php" method="POST" class="bg-white p-6 rounded-xl shadow grid gap-3">
            <input type="text" name="departure_city" placeholder="Ville de départ" required class="border p-2 rounded">
            <input type="text" name="arrival_city" placeholder="Ville d'arrivée" required class="border p-2 rounded">
            <input type="date" name="trip_date" required class="border p-2 rounded">
            <input type="time" name="trip_time" required class="border p-2 rounded">
            <input type="number" name="price" placeholder="Prix (DH)" min="0" required class="border p-2 rounded">
            <input type="number" name="seats_total" placeholder="Places disponibles" min="1" required class="border p-2 rounded">
            <button type="submit" class="bg-blue-600 text-white p-2 rounded">Publier</button>
        </form>
    </main>
</body>

</html>