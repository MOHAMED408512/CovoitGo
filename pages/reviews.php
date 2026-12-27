<?php
session_start();
require_once __DIR__ . '/../config/db.php';



$result = $conn->query(
    "SELECT passager.name AS passager, chifor.name AS chifor,
            trips.departure_city, trips.arrival_city, reviews.note, reviews.comment
     FROM reviews
     INNER JOIN reservations ON reviews.reservation_id = reservations.id
     INNER JOIN trips ON reservations.trip_id = trips.id
     INNER JOIN users passager ON reservations.passenger_id = passager.id
     INNER JOIN users chifor ON trips.driver_id = chifor.id"
);


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Les avis - CovoitGo</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

    <?php require_once __DIR__ . '/../config/header.php'; ?>

    <main class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Les avis</h1>

        <div class="grid gap-4 md:grid-cols-2">


            <!-- foreach ($result as $review) = " for each avis f résultat, 3tih smiya $review" (b7al for of f JS) -->
            <?php foreach ($result as $review): ?>


                
                <article class="bg-white rounded-xl shadow p-4">
    <h2 class="font-bold"><?= htmlspecialchars($review['passager']) ?></h2>
    <p>Conducteur : <?= htmlspecialchars($review['chifor']) ?></p>
    <p><?= htmlspecialchars($review['departure_city']) ?> → <?= htmlspecialchars($review['arrival_city']) ?></p>
    <p>Note : <?= $review['note'] ?> / 5</p>
    <p class="text-gray-500"><?= htmlspecialchars($review['comment'] ?? '') ?></p>
</article>


            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>