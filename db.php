<?php
$servername = "localhost";
$username = "root";
$password = "root"; // Substitua pela sua senha do MySQL
$database = "loja_online";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $database);

// Checar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
