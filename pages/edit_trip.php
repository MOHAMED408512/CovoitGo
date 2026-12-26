<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$trip_id = intval($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// njibo trip, but only if its the one whos cennected ( l user mconnecté)
$statementPHPtoSQL = $conn->prepare("SELECT * FROM trips WHERE id = ? AND driver_id = ?");
$statementPHPtoSQL->bind_param("ii", $trip_id, $user_id);
$statementPHPtoSQL->execute();
$trip = $statementPHPtoSQL->get_result()->fetch_assoc();

// Ila machi dyalo wla ma kaynch rj3o
if (!$trip) {
    header('Location: my_trips.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier le trajet - CovoitGo</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

    <?php require_once __DIR__ . '/../config/header.php'; ?>

    <main class="max-w-md mx-auto p-6">
        <a href="my_trips.php" class="text-blue-600 underline">← Mes trajets</a>
        <h1 class="text-2xl font-bold my-4">Modifier le trajet</h1>

        <form action="../traitements/edit_trip_action.php" method="POST" class="bg-white p-6 rounded-xl shadow grid gap-3">
            <input type="hidden" name="id" value="<?= $trip['id'] ?>">
            <input type="text" name="departure_city" value="<?= htmlspecialchars($trip['departure_city']) ?>" required class="border p-2 rounded">
            <input type="text" name="arrival_city" value="<?= htmlspecialchars($trip['arrival_city']) ?>" required class="border p-2 rounded">
            <input type="date" name="trip_date" value="<?= $trip['trip_date'] ?>" required class="border p-2 rounded">
            <input type="time" name="trip_time" value="<?= $trip['trip_time'] ?>" required class="border p-2 rounded">
            <input type="number" name="price" value="<?= $trip['price'] ?>" min="0" required class="border p-2 rounded">
            <input type="number" name="seats_total" value="<?= $trip['seats_total'] ?>" min="1" required class="border p-2 rounded">
            <button type="submit" class="bg-blue-600 text-white p-2 rounded">Enregistrer</button>
        </form>
    </main>
</body>
</html>