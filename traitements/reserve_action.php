<?php
session_start();
require_once __DIR__ . '/../config/db.php';

//   user should be connected  w POST
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ../pages/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$trip_id = intval($_POST['trip_id'] ?? 0);
$seats   = intval($_POST['seats'] ?? 0);

if ($seats < 1) {
    $_SESSION['error'] = "Nombre de places invalide.";
    header('Location: ../index.php');
    exit;
}

// getting the trip
$statementPHPtoSQL = $conn->prepare("SELECT driver_id, seats_total, trip_date FROM trips WHERE id = ?");
$statementPHPtoSQL->bind_param("i", $trip_id);
$statementPHPtoSQL->execute();
$trip = $statementPHPtoSQL->get_result()->fetch_assoc();

if (!$trip) {
    $_SESSION['error'] = "Trajet introuvable.";
    header('Location: ../index.php');
    exit;
}

// a Conducteur cant reserve his own trip dyalo


if ($trip['driver_id'] == $user_id) {
    $_SESSION['error'] = "Vous ne pouvez pas réserver votre propre trajet.";
    header('Location: ../index.php');
    exit;
}

//  Trip ma fatch
if ($trip['trip_date'] < date('Y-m-d')) {
    $_SESSION['error'] = "Ce trajet est déjà passé.";
    header('Location: ../index.php');
    exit;
}

//  Places deja reservees (bla les annulees)
$statementPHPtoSQL = $conn->prepare(
    "SELECT COALESCE(SUM(seats_reserved), 0) AS reserved
     FROM reservations WHERE trip_id = ? AND status != 'annulee'"
);
$statementPHPtoSQL->bind_param("i", $trip_id);
$statementPHPtoSQL->execute();
$reserved = $statementPHPtoSQL->get_result()->fetch_assoc()['reserved'];

$remaining = $trip['seats_total'] - $reserved;

if ($seats > $remaining) {
    $_SESSION['error'] = "Il ne reste que $remaining place(s).";
    header('Location: ../index.php');
    exit;
}

//  if evrything is right: INSERT into reservation table
$statementPHPtoSQL = $conn->prepare(
    "INSERT INTO reservations (trip_id, passenger_id, seats_reserved) VALUES (?, ?, ?)"
);
$statementPHPtoSQL->bind_param("iii", $trip_id, $user_id, $seats);
$statementPHPtoSQL->execute();

$_SESSION['success'] = "Réservation enregistrée.";
header('Location: ../index.php');
exit;