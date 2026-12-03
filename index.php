<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <img src="uploads/logo.png" width="180px">
        <h1>Bicho Bom</h1>
        <p class="subtitulo">Sistema de gerenciamento do pet shop</p>

        <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION["usuario"]); ?>! 🐾</h2>

        <p><strong>Produtos e Estoque:</strong></p>
        <a href="cadastro_servicos.html">Cadastrar produto</a> | 
        <a href="listar.php">Listar produtos</a>

        <br><br>

        <p><strong>Gestão de Pets:</strong></p>
        <a href="cadastrar_pet.html">Cadastrar pet</a> | 
        <a href="listar_pets.php">Listar / Editar pets</a>

        <br><br>

        <p><strong>Institucional:</strong></p>
        <a href="sobre.html">Sobre Nós</a> | 
        <a href="logout.php">🏃‍♀️‍➡️ Sair do sistema</a>

        <p class="rodape">Bicho Bom © 2026 | Todos os direitos reservados</p>
    </div>
</body>
</html>
