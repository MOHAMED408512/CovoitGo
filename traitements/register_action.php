<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/register.php');
    exit;
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';


//  verifier que les champs sont remplis
if ($name === '' || $email === '' || $phone === '' || $password === '') {
    $_SESSION['error'] = "Tous les champs sont obligatoires.";
    header('Location: ../pages/register.php');
    exit;
}

//  Verifie email valide
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Email invalide.";
    header('Location: ../pages/register.php');
    exit;
}

// Verifier que l'email et téléphone n'existent pas deja
$statementPHPtoSQL = $conn->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
$statementPHPtoSQL->bind_param("ss", $email, $phone);
$statementPHPtoSQL->execute();
$statementPHPtoSQL->store_result();

if ($statementPHPtoSQL->num_rows > 0) {
    $_SESSION['error'] = "Email ou téléphone déjà utilisé.";
    header('Location: ../pages/register.php');
    exit;
}
$statementPHPtoSQL->close();

//  Hacher le mot de passe et enregistrer
$hash = password_hash($password, PASSWORD_DEFAULT);

$statementPHPtoSQL = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
$statementPHPtoSQL->bind_param("ssss", $name, $email, $phone, $hash);
$statementPHPtoSQL->execute();

// NEW: dkhel l user direct
$_SESSION['user_id']   = $conn->insert_id;
$_SESSION['user_name'] = $name;

header('Location: ../index.php');
exit;