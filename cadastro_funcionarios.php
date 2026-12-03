<?php

include "conexao.php";

$nome = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];

$senha = password_hash($senha, PASSWORD_DEFAULT);

$sql = "SELECT * FROM funcionarios
WHERE email = '$email'";

$resultado = $conexao->query($sql);

if ($resultado->rowCount() > 0) {
    echo "Erro: este e-mail ja está cadastrado.";
} else {
    $sql = "INSERT INTO funcionarios (nome, email, senha)
    VALUES ('$nome', '$email', '$senha')";

if ($conexao->query($sql)) {
    echo "Funcionário cadastrado com sucesso!";
    echo "<br><a href='login.html'>Fazer login</a>";
} else {
    echo "Erro ao cadastrar funcionário.";
}
}