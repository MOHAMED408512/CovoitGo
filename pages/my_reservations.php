<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT reservations.id, reservations.seats_reserved, reservations.status,
               trips.departure_city, trips.arrival_city, trips.trip_date, trips.trip_time, trips.price,
               users.name AS driver_name,
               reviews.id AS review_id  
        FROM reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        INNER JOIN users ON trips.driver_id = users.id
        LEFT JOIN reviews ON reviews.reservation_id = reservations.id  
        WHERE reservations.passenger_id = ?
        ORDER BY trips.trip_date";

$statementPHPtoSQL = $conn->prepare($sql);
$statementPHPtoSQL->bind_param("i", $user_id);
$statementPHPtoSQL->execute();
$result = $statementPHPtoSQL->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes réservations - CovoitGo</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

    <?php require_once __DIR__ . '/../config/header.php'; ?>

    <main class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Mes réservations</h1>

        <?php if ($result->num_rows == 0): ?>
            <p>Aucune réservation.</p>
        <?php endif; ?>

        <div class="grid gap-4 md:grid-cols-2">
            <?php while ($res = $result->fetch_assoc()): ?>
                <article class="bg-white rounded-xl shadow p-4">
                    <h2 class="font-bold">
                        <?= htmlspecialchars($res['departure_city']) ?> →
                        <?= htmlspecialchars($res['arrival_city']) ?>
                    </h2>
                    <p class="text-gray-500"><?= $res['trip_date'] ?> à <?= $res['trip_time'] ?></p>
                    <p>Conducteur : <?= htmlspecialchars($res['driver_name']) ?></p>
                    <p><?= $res['seats_reserved'] ?> place(s) · <?= $res['price'] ?> DH</p>
                    <p class="mt-2 font-bold">Statut : <?= htmlspecialchars($res['status']) ?></p>


                    <?php if ($res['review_id']): ?>
                        <p class="text-green-600">Avis envoyé ✅</p>
                    <?php elseif ($res['status'] == 'confirmee' && $res['trip_date'] < date('Y-m-d')): ?>
                        <a class="text-blue-600 underline" href="create_review.php?reservation_id=<?= $res['id'] ?>">
                            Laisser un avis
                        </a>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>
        </div>
    </main>
</body>
</html>