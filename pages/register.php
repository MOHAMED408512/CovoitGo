<?php session_start();// Formulaire b 4 champs: name, email, phone, password (b method="POST").
 ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - CovoitGo</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100">

    <?php require_once __DIR__ . '/../config/header.php'; ?>

    <main class="max-w-md mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Créer un compte</h1>

        <?php if (!empty($_SESSION['error'])): ?>
            <p class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="../traitements/register_action.php" method="POST" class="bg-white p-6 rounded-xl shadow grid gap-3">
            <input type="text" name="name" placeholder="Nom" required class="border p-2 rounded">
            <input type="email" name="email" placeholder="Email" required class="border p-2 rounded">
            <input type="text" name="phone" placeholder="Téléphone" required class="border p-2 rounded">
            <input type="password" name="password" placeholder="Mot de passe" required class="border p-2 rounded">
            <button type="submit" class="bg-blue-600 text-white p-2 rounded">S'inscrire</button>
        </form>

        <p class="mt-4 text-center">
    Déjà un compte ? <a href="login.php" class="text-blue-600 underline">Se connecter</a>
</p>




<p class="mt-8 text-center">
    <a href="../index.php" class="text-blue-600 underline">← Retour à l'accueil</a>
</p>
    </main>
</body>
</html>