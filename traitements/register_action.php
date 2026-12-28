<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// if he didnt come from the formulaire return him
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/register.php');
    exit;
}

//  reading les données 
$name     = trim($_POST['name']);
$email    = trim($_POST['email']);
$phone    = trim($_POST['phone']);
$password = $_POST['password'];

// Verification if theres a problem, put a  message f $error
$error = '';

if ($name == '' || $email == '' || $phone == '' || $password == '') {
    $error = "Tous les champs sont obligatoires.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { // if the email is not right
    $error = "Email invalide.";
} else {

    
    // email wla phone deja kayn?
    $check = $conn->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
    $check->bind_param("ss", $email, $phone);
    $check->execute();
    
    if ($check->get_result()->fetch_assoc()) {
        $error = "Email ou téléphone déjà utilisé.";
    }
}

// if theres an error, return to the formulaire m3a message
if ($error != '') {
    $_SESSION['error'] = $error;
    header('Location: ../pages/register.php');
    exit;
}

// everything is right hash l password w sjel
$hash = password_hash($password, PASSWORD_DEFAULT);

$insert = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
$insert->bind_param("ssss", $name, $email, $phone, $hash);
$insert->execute();

// 6. Dkhl l user direct
$_SESSION['user_id']   = $conn->insert_id;
$_SESSION['user_name'] = $name;

header('Location: ../index.php');
exit;