<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ordem_servico";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Erro ao conectar: " . $conn->connect_error);
}
?>
