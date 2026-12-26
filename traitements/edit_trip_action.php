<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ../pages/login.php');
    exit;
}



$id             = intval($_POST['id']);
$user_id        = $_SESSION['user_id'];
$departure_city = trim($_POST['departure_city']);
$arrival_city   = trim($_POST['arrival_city']);
$trip_date      = $_POST['trip_date'];
$trip_time      = $_POST['trip_time'];
$price          = intval($_POST['price']);
$seats_total    = intval($_POST['seats_total']);

if ($departure_city == '' || $arrival_city == '' || $trip_date == '' || $trip_time == '' || $seats_total < 1 || $price < 0) {
    header('Location: ../pages/edit_trip.php?id=' . $id);
    exit;
}

$sql = "UPDATE trips
        SET departure_city = ?, arrival_city = ?, trip_date = ?, trip_time = ?, price = ?, seats_total = ?
        WHERE id = ? AND driver_id = ?";
$statementPHPtoSQL = $conn->prepare($sql);
$statementPHPtoSQL->bind_param("ssssiiii", $departure_city, $arrival_city, $trip_date, $trip_time, $price, $seats_total, $id, $user_id);
$statementPHPtoSQL->execute();

header('Location: ../pages/my_trips.php');
exit;