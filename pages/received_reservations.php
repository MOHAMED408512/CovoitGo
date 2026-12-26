<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT reservations.id, reservations.seats_reserved, reservations.status,
               trips.departure_city, trips.arrival_city, trips.trip_date,
               users.name AS passenger_name
        FROM reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        INNER JOIN users ON reservations.passenger_id = users.id
        WHERE trips.driver_id = ?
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
    <title>Réservations reçues - CovoitGo</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

    <?php require_once __DIR__ . '/../config/header.php'; ?>

    <main class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Réservations reçues</h1>

        <?php if ($result->num_rows == 0): ?>
            <p>Aucune réservation reçue.</p>
        <?php endif; ?>

        <div class="grid gap-4 md:grid-cols-2">
            <?php while ($res = $result->fetch_assoc()): ?>
                <article class="bg-white rounded-xl shadow p-4">
                    <h2 class="font-bold">
                        <?= htmlspecialchars($res['departure_city']) ?> →
                        <?= htmlspecialchars($res['arrival_city']) ?>
                    </h2>
                    <p class="text-gray-500"><?= $res['trip_date'] ?></p>
                    <p>Passager : <?= htmlspecialchars($res['passenger_name']) ?> · <?= $res['seats_reserved'] ?> place(s)</p>
                    <p class="font-bold">Statut : <?= htmlspecialchars($res['status']) ?></p>

                    <form action="../traitements/update_reservation_action.php" method="POST" class="flex gap-2 mt-3">
                        <input type="hidden" name="reservation_id" value="<?= $res['id'] ?>">
                        <button name="status" value="confirmee" class="bg-green-600 text-white px-3 py-1 rounded">Confirmer</button>
                        <button name="status" value="annulee" class="bg-red-600 text-white px-3 py-1 rounded">Annuler</button>
                    </form>
                </article>
            <?php endwhile; ?>
        </div>
    </main>
</body>
</html>