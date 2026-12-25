<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/login.php');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$statementPHPtoSQL = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
$statementPHPtoSQL->bind_param("s", $email);
$statementPHPtoSQL->execute();
$user = $statementPHPtoSQL->get_result()->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    header('Location: ../index.php');
    exit;
}

$_SESSION['error'] = "Email ou mot de passe incorrect.";
header('Location: ../pages/login.php');
exit;