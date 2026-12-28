<?php
$host = getenv("MYSQL_HOST");
$port = getenv("MYSQL_PORT");
$db = getenv("MYSQL_DATABASE");
$user = getenv("MYSQL_USER");
$password = getenv("MYSQL_PASSWORD");



try{
    $conn = mysqli_connect($host,$user,$password,$db,(int)$port); // php trying to connect 
    mysqli_set_charset($conn, "utf8mb4");
}catch(mysqli_sql_exception $error){     // if kyn error cath it
    die("Erreur de connexion : " . $error->getMessage());
}
?>