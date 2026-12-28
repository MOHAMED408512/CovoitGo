<?php
session_start();
require_once __DIR__ . '/../config/db.php';
// if it didnt connect return to login
if (!isset($_SESSION['user_id'])) {   // wach user_id kayn f session?

    header('Location: ../pages/login.php'); // no dih l login bx yconnecte
    exit;
}

//  if it didnt come (POST), return
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ../pages/create_trip.php');
    exit;
}

//  reading les données
$driver_id      = $_SESSION['user_id'];
$departure_city = trim($_POST['departure_city']);
$arrival_city   = trim($_POST['arrival_city']);
$trip_date      = $_POST['trip_date'];
$trip_time      = $_POST['trip_time'];
$price          = intval($_POST['price']);
$seats_total    = intval($_POST['seats_total']);

// verifiw wach everything right
if ($departure_city == '' || $arrival_city == '' || $trip_date == '' || $trip_time == '') {
    $_SESSION['error'] = "Tous les champs sont obligatoires.";
    header('Location: ../pages/create_trip.php');
    exit;
}

if ($seats_total < 1 || $price < 0) {
    $_SESSION['error'] = "Prix ou nombre de places invalide.";
    header('Location: ../pages/create_trip.php');
    exit;
}





// enregistriw f DB (requête préparée)
$sql = "INSERT INTO trips (driver_id, departure_city, arrival_city, trip_date, trip_time, price, seats_total)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        // stmt : means a prepared SQL instruction (order) that PHP sends to MySQL.
$statementPHPtoSQL = $conn->prepare($sql);
$statementPHPtoSQL->bind_param("issssii", $driver_id, $departure_city, $arrival_city, $trip_date, $trip_time, $price, $seats_total);
$statementPHPtoSQL->execute();

//  return to l l'accueil
header('Location: ../index.php');
exit;