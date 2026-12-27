<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../pages/login.php');
    exit;
}

//  get les données
$user_id        = $_SESSION['user_id'];
$reservation_id = $_POST['reservation_id'];
$note           = $_POST['note'];
$comment        = $_POST['comment'];

if ($note < 1 || $note > 5) {
    die("note between 1 w 5.");
}

// verification
$sql = "SELECT reservations.id FROM reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        WHERE reservations.id = ?
          AND reservations.passenger_id = ?
          AND reservations.status = 'confirmee'
          AND trips.trip_date < CURDATE()

/*if had reservation deja 3ndha avis? if yes → not allowed to give an avis */
          AND reservations.id NOT IN (SELECT reservation_id FROM reviews)";



$check = $conn->prepare($sql); //prepare the question

$check->bind_param("ii", $reservation_id, $user_id); // fill them ?

$check->execute(); // execute send it

if (!$check->get_result()->fetch_assoc()) {
    die("you cant give a review a mskin");
}

// insertion
$insert = $conn->prepare("INSERT INTO reviews (reservation_id, note, comment) VALUES (?, ?, ?)");
$insert->bind_param("iis", $reservation_id, $note, $comment);
$insert->execute();

header('Location: ../pages/my_reservations.php');