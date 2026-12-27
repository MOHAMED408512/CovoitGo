<?php
session_start();
require_once __DIR__ . '/config/db.php';

$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

// query
$sql = "SELECT * FROM trips
        WHERE departure_city LIKE ?
          AND arrival_city LIKE ?
          -- AND trip_date >= CURDATE()
        ORDER BY trip_date";

$statementPHPtoSQL = $conn->prepare($sql);             // wjjed
$statementPHPtoSQL->execute(["%$from%", "%$to%"]);     // 3mmer les ? w sift
$result = $statementPHPtoSQL->get_result();            // jib resultat
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CovoitGo</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

    <?php require_once __DIR__ . '/config/header.php'; ?>

    <main class="max-w-4xl mx-auto p-6">


        <h1 class="text-3xl font-bold mb-6">Prochains trajets</h1>



        <!-- errors filled f traitements/reserve_action -->
<p class="text-red-600"><?= $_SESSION['error'] ?? '' ?></p>
<p class="text-green-600 mb-4"><?= $_SESSION['success'] ?? '' ?></p>
<?php unset($_SESSION['error'], $_SESSION['success']); ?>







        <form method="GET" class="flex gap-2 mb-6">
            <input type="text" name="from" placeholder="Départ" class="border p-2 rounded"
                   value="<?= htmlspecialchars($from) ?>">
            <input type="text" name="to" placeholder="Arrivée" class="border p-2 rounded"
                   value="<?= htmlspecialchars($to) ?>">
            <button type="submit" class="bg-blue-600 text-white px-4 rounded">Rechercher</button>
        </form>

        <?php if ($result->num_rows == 0): ?>
            <p>Aucun trajet.</p>
        <?php endif; ?>

        <div class="grid gap-4 md:grid-cols-3">
            <?php while ($trip = $result->fetch_assoc()): ?>
                <article class="bg-white rounded-xl shadow p-4">
                    <h2 class="font-bold">
                        <?= htmlspecialchars($trip['departure_city']) ?> →
                        <?= htmlspecialchars($trip['arrival_city']) ?>
                    </h2>
                    <p class="text-gray-500"><?= $trip['trip_date'] ?> à <?= $trip['trip_time'] ?></p>
                    <p class="text-xl font-bold text-blue-600 mt-2"><?= $trip['price'] ?> DH</p>



                    


<?php  if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $trip['driver_id']): ?>
    <form action="traitements/reserve_action.php" method="POST" class="mt-3 flex gap-2">
        <input type="hidden" name="trip_id" value="<?= $trip['id'] ?>">
        <input type="number" name="seats" min="1" value="1" required class="border p-1 rounded w-16">
        <button type="submit" class="bg-green-600 text-white px-3 rounded">Réserver</button>
      </form>
<?php endif; ?>





                </article>
            <?php endwhile; ?>
        </div>
    </main>
</body>
</html>