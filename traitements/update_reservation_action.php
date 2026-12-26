<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// should be mconnecté w coming from formulaire POST
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ../pages/login.php');
    exit;
}

//  reading les données
$user_id        = $_SESSION['user_id'];                  // conducteur mconnecté
$reservation_id = intval($_POST['reservation_id'] ?? 0); // wich reservation
$status         = $_POST['status'] ?? '';                // whats the new status 

//  Ghir had 3 9iyam mqboulin ila chi wa7ed beddel lHTML w 7ot 7aja khra, nrefuseha
$allowed = ['en_attente', 'confirmee', 'annulee'];


//in_array($status, $allowed) = "wach $status kayn f lista $allowed?" like (allowed.includes(status) f JS)
if (!in_array($status, $allowed)) {       //! =  menas no  if the $status not in the list              
    header('Location: ../pages/received_reservations.php');
    
    exit;       //if $status not in the list, reutrn the user to the page and stop the code (exit), donc UPDATE ma kaytnfdch

}

//  UPDATE: changing l-status
//    JOIN trips + "trips.driver_id = ?" = ma y9derch ybedel ghir reservations dyal hiw own trips
$sql = "UPDATE reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        SET reservations.status = ?
        WHERE reservations.id = ? AND trips.driver_id = ?";
$statementPHPtoSQL = $conn->prepare($sql);
$statementPHPtoSQL->bind_param("sii", $status, $reservation_id, $user_id);
$statementPHPtoSQL->execute();

//  return l page dyal réservations reçues
header('Location: ../pages/received_reservations.php');
exit;