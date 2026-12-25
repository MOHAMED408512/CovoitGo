<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];



//where driverid=? (id mn session means each conducteur can only see his trips )
$statementPHPtoSQL = $conn->prepare("SELECT * FROM trips WHERE driver_id = ? ORDER BY trip_date");
$statementPHPtoSQL->bind_param("i", $user_id);
$statementPHPtoSQL->execute();
$result = $statementPHPtoSQL->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes trajets - CovoitGo</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">
    <main class="max-w-4xl mx-auto p-6">
        <a href="../index.php" class="text-blue-600 underline">← Accueil</a>
        <h1 class="text-2xl font-bold my-4">Mes trajets</h1>

        <?php if ($result->num_rows == 0): ?>
            <p>Aucun trajet.</p>
        <?php endif; ?>

        <div class="grid gap-4 md:grid-cols-2">
            <?php while ($trip = $result->fetch_assoc()): ?>
                <article class="bg-white rounded-xl shadow p-4">
                    <h2 class="font-bold">
                        <?= htmlspecialchars($trip['departure_city']) ?> →
                        <?= htmlspecialchars($trip['arrival_city']) ?>
                    </h2>
                    <p class="text-gray-500"><?= $trip['trip_date'] ?> à <?= $trip['trip_time'] ?></p>
                    <p><?= $trip['price'] ?> DH · <?= $trip['seats_total'] ?> places</p>

                    <div class="flex gap-3 mt-3">
                        <a href="edit_trip.php?id=<?= $trip['id'] ?>" class="text-blue-600 underline">Modifier</a>
                        <a href="../traitements/delete_trip.php?id=<?= $trip['id'] ?>"
                           onclick="return confirm('Supprimer ce trajet ?')"
                           class="text-red-600 underline">Supprimer</a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    </main>
</body>
</html>