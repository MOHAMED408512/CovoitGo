<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// user must be logged in and the request must come from the form (POST)
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ../pages/login.php');
    exit;
}




// read the data (user id comes from the session, never from the form)
$user_id = $_SESSION['user_id'];
$trip_id = intval($_POST['trip_id'] ?? 0);
$seats   = intval($_POST['seats'] ?? 0);

// get the trip
$getTrip = $conn->prepare("SELECT driver_id, seats_total, trip_date FROM trips WHERE id = ?");
$getTrip->bind_param("i", $trip_id);
$getTrip->execute();
$trip = $getTrip->get_result()->fetch_assoc();

// count the seats already booked (cancelled reservations don't count)
$getBooked = $conn->prepare(
    "SELECT COALESCE(SUM(seats_reserved), 0) AS booked
     FROM reservations WHERE trip_id = ? AND status != 'annulee'"
);
$getBooked->bind_param("i", $trip_id);
$getBooked->execute();
$booked = $getBooked->get_result()->fetch_assoc()['booked'];

// seats still free (0 if the trip does not exist)
$remaining = ($trip['seats_total'] ?? 0) - $booked;

// check all the rules, the first problem found becomes the error message
$error = '';

if ($seats < 1) {
    $error = "Nombre de places invalide.";
} elseif (!$trip) {
    $error = "Trajet introuvable.";
} elseif ($trip['driver_id'] == $user_id) {
    $error = "Vous ne pouvez pas réserver votre propre trajet.";
} elseif ($trip['trip_date'] < date('Y-m-d')) {
    $error = "Ce trajet est déjà passé.";
} elseif ($seats > $remaining) {
    $error = "Il ne reste que $remaining place(s).";
}

// if there is an error, go back to the home page and show it
if ($error != '') {
    $_SESSION['error'] = $error;
    header('Location: ../index.php');
    exit;
}

// everything is fine: save the reservation
$insert = $conn->prepare("INSERT INTO reservations (trip_id, passenger_id, seats_reserved) VALUES (?, ?, ?)");
$insert->bind_param("iii", $trip_id, $user_id, $seats);
$insert->execute();

$_SESSION['success'] = "Réservation enregistrée.";
header('Location: ../index.php');
exit;