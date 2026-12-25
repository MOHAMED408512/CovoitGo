<?php
$host = getenv("MYSQL_HOST");
$port = getenv("MYSQL_PORT");
$db = getenv("MYSQL_DATABASE");
$user = getenv("MYSQL_USER");
$password = getenv("MYSQL_PASSWORD");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);



try{
    $conn = mysqli_connect($host,$user,$password,$db,(int)$port);
    mysqli_set_charset($conn, "utf8mb4");
}catch(mysqli_sql_exception $e){
    die("Erreur de connexion : " . $e->getMessage());
}
?>