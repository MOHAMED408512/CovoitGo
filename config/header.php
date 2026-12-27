<nav class="bg-white shadow p-4 flex gap-4">
    <a href="/index.php" class="font-bold">CovoitGo</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <span>Salut, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
        <a href="/pages/create_trip.php">Publier un trajet</a>
        <a href="/pages/my_trips.php">Mes trajets</a>
        <a href="/traitements/logout_action.php">Déconnexion</a>
        <a href="/pages/my_reservations.php">Mes réservations</a>
        <a href="/pages/received_reservations.php">Réservations reçues</a>
        <a href="/pages/reviews.php">Les avis</a>
    <?php else: ?>
        <a href="/pages/login.php">Connexion</a>
        <a href="/pages/register.php">Inscription</a>
    <?php endif; ?>
</nav>