<?php
$host = "db";
$user = "root";
$password = "root";
$database = "Myapp_base";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Conexiunea a eșuat: " . $conn->connect_error);
}

echo "<h1>Aplicație web conectată la MySQL</h1>";
echo "<p>Conexiunea la baza de date Myapp_base a fost realizată cu succes!</p>";
?>