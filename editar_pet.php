<?php
include "conexao.php";

// Se o formulário foi enviado (POST), salva as alterações
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["id"];
    $nome_pet = $_POST["nome_pet"];
    $especie = $_POST["especie"];
    $raca = $_POST["raca"];
    $idade = $_POST["idade"];
    $nome_tutor = $_POST["nome_tutor"];
    $telefone_tutor = $_POST["telefone_tutor"];

    // Verifica se enviou uma foto nova
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
        $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        $nomeFoto = uniqid("pet_") . "." . $extensao;
        move_uploaded_file($_FILES["foto"]["tmp_name"], "uploads/" . $nomeFoto);

        $sql = "UPDATE tb_pets SET 
                nome_pet = '$nome_pet', especie = '$especie', raca = '$raca', 
                idade = '$idade', nome_tutor = '$nome_tutor', telefone_tutor = '$telefone_tutor', 
                foto = '$nomeFoto' 
                WHERE id = $id";
    } else {
        // Mantém a foto antiga
        $sql = "UPDATE tb_pets SET 
                nome_pet = '$nome_pet', especie = '$especie', raca = '$raca', 
                idade = '$idade', nome_tutor = '$nome_tutor', telefone_tutor = '$telefone_tutor' 
                WHERE id = $id";
    }

    if ($conexao->query($sql)) {
        header("Location: listar_pets.php");
        exit;
    } else {
        echo "Erro ao atualizar os dados do pet.";
    }
}

// Busca os dados atuais do pet pelo ID da URL
$id = $_GET["id"] ?? 0;
$sql = "SELECT * FROM tb_pets WHERE id = $id";
$resultado = $conexao->query($sql);
$pet = $resultado->fetch(PDO::FETCH_ASSOC);

if (!$pet) {
    die("Pet não encontrado! <a href='listar_pets.php'>Voltar</a>");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pet | Pet Shop Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Pet Shop Bicho Bom</h1>
        <h2>Editar Dados do Pet 🐾</h2>

        <form action="editar_pet.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $pet["id"]; ?>">

            <label>Nome do Pet:</label>
            <input type="text" name="nome_pet" value="<?php echo htmlspecialchars($pet["nome_pet"]); ?>" required>

            <label>Foto atual:</label>
            <?php if ($pet["foto"]): ?>
                <img src="uploads/<?php echo htmlspecialchars($pet["foto"]); ?>" width="120px"><br>
            <?php endif; ?>

            <label>Trocar foto (opcional):</label>
            <input type="file" name="foto" accept="image/*">

            <label>Espécie:</label>
            <select name="especie" required>
                <option value="Cachorro" <?php if($pet["especie"] == "Cachorro") echo "selected"; ?>>Cachorro</option>
                <option value="Gato" <?php if($pet["especie"] == "Gato") echo "selected"; ?>>Gato</option>
                <option value="Ave" <?php if($pet["especie"] == "Ave") echo "selected"; ?>>Ave</option>
                <option value="Roedor" <?php if($pet["especie"] == "Roedor") echo "selected"; ?>>Roedor</option>
                <option value="Outro" <?php if($pet["especie"] == "Outro") echo "selected"; ?>>Outro</option>
            </select>

            <label>Raça:</label>
            <input type="text" name="raca" value="<?php echo htmlspecialchars($pet["raca"]); ?>" required>

            <label>Idade:</label>
            <input type="text" name="idade" value="<?php echo htmlspecialchars($pet["idade"]); ?>" required>

            <label>Nome do Tutor:</label>
            <input type="text" name="nome_tutor" value="<?php echo htmlspecialchars($pet["nome_tutor"]); ?>" required>

            <label>Telefone do Tutor:</label>
            <input type="text" name="telefone_tutor" value="<?php echo htmlspecialchars($pet["telefone_tutor"]); ?>" required>

            <button type="submit">Salvar Alterações</button>
        </form>

        <br>
        <a href="listar_pets.php">Cancelar e Voltar</a>
    </div>
</body>
</html>
