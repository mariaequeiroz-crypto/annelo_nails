<?php
include "config/conexao.php";
$nome = $_POST ["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];
$senha = password_hash($senha, PASSWORD_DEFAULT);
$sql = "SELECT * FROM usuários WHERE email = '$email'";
$resultado = $conexao->query($sql);
if ($resultado->rowCount()>0) {
    echo "Erro: este e-mail já está cadastrado.";
} else {
    $sql = "INSERT INTO usuários (nome, email, senha)
    VALUES ('$nome', '$email', '$senha')";
    if ($conexao->query($sql)) {
        echo "Usuário cadastrado com sucesso!";
        echo "<br><a href='login.html'>Fazer Login</a>";
    } else {
        echo "Erro ao cadastrar usuário";
    }
}