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
    <title>Laisser un avis - CovoitGo</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

    <?php require_once __DIR__ . '/../config/header.php'; ?>

    <main class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Laisser un avis</h1>

        <form action="../traitements/create_review_action.php" method="POST"
              class="bg-white rounded-xl shadow p-4 flex flex-col gap-3">

            <input type="hidden" name="reservation_id"
                   value="<?= htmlspecialchars($_GET['reservation_id'] ?? '') ?>">

            <label for="note" class="font-bold">Note (1 à 5)</label>
            <input type="number" id="note" name="note" min="1" max="5" required
                   class="border rounded p-2">

            <label for="comment" class="font-bold">Commentaire</label>
            <textarea id="comment" name="comment" maxlength="400" rows="4"
                      class="border rounded p-2"></textarea>

            <button class="bg-blue-600 text-white rounded px-3 py-2">Envoyer</button>
        </form>
    </main>
</body>
</html>