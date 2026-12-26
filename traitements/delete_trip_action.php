<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: ../pages/login.php');
    exit;
}

$trip_id = intval($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// checking if this trip dyal user li mconnecte ( conducteur user should be driver)
$statementPHPtoSQL = $conn->prepare("SELECT id FROM trips WHERE id = ? AND driver_id = ?");
$statementPHPtoSQL->bind_param("ii", $trip_id, $user_id);
$statementPHPtoSQL->execute();
$trip = $statementPHPtoSQL->get_result()->fetch_assoc();

if (!$trip) {
    header('Location: ../pages/my_trips.php');
    exit;
}

// delete les avis dyal reservations dyal had trip
$statementPHPtoSQL = $conn->prepare("DELETE FROM reviews WHERE reservation_id IN (SELECT id FROM reservations WHERE trip_id = ?)");
$statementPHPtoSQL->bind_param("i", $trip_id);
$statementPHPtoSQL->execute();

//  delete les reservations
$statementPHPtoSQL = $conn->prepare("DELETE FROM reservations WHERE trip_id = ?");
$statementPHPtoSQL->bind_param("i", $trip_id);
$statementPHPtoSQL->execute();

//  delete trip
$statementPHPtoSQL = $conn->prepare("DELETE FROM trips WHERE id = ?");
$statementPHPtoSQL->bind_param("i", $trip_id);
$statementPHPtoSQL->execute();

header('Location: ../pages/my_trips.php');
exit;