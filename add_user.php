<?php
include 'db.php';

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$senha = password_hash($_POST['senha'], PASSWORD_BCRYPT);

$sql = "INSERT INTO usuarios (nome, email, telefone, senha)
VALUES ('$nome', '$email', '$telefone', '$senha')";

if ($conn->query($sql) === TRUE) {
    echo "Novo usuário adicionado com sucesso!";
} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
