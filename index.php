<?php
session_start();
require_once __DIR__ . '/config/db.php';
$result = mysqli_query($conn, "SELECT * FROM trips ORDER BY trip_date");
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




    <nav class="bg-white shadow p-4 flex gap-4">
        <a href="index.php" class="font-bold">CovoitGo</a>

        
        <?php if (isset($_SESSION['user_id'])): ?>
            <span>Salut, <?= htmlspecialchars($_SESSION['user_name']) ?></span>

            <a href="pages/create_trip.php">Publier un trajet</a>
            <a href="pages/my_trips.php">Mes trajets</a>
            <a href="traitements/logout.php">Déconnexion</a>
        <?php else: ?>
            <a href="pages/login.php">Connexion</a>
            <a href="pages/register.php">Inscription</a>
        <?php endif; ?>
    </nav>


    
    <main class="max-w-4xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Prochains trajets</h1>

        <div class="grid gap-4 md:grid-cols-3">
            <?php while ($trip = mysqli_fetch_assoc($result)): ?>
                <article class="bg-white rounded-xl shadow p-4">
                    <h2 class="font-bold">
                        <?= htmlspecialchars($trip['departure_city']) ?> →
                        <?= htmlspecialchars($trip['arrival_city']) ?>
                    </h2>
                    <p class="text-gray-500"><?= $trip['trip_date'] ?> à <?= $trip['trip_time'] ?></p>
                    <p class="text-xl font-bold text-blue-600 mt-2"><?= $trip['price'] ?> DH</p>
                </article>
            <?php endwhile; ?>
        </div>
    </main>
</body>
</html>