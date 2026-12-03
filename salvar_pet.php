<?php
include "conexao.php";

$nome_pet = $_POST["nome_pet"];
$especie = $_POST["especie"];
$raca = $_POST["raca"];
$idade = $_POST["idade"];
$nome_tutor = $_POST["nome_tutor"];
$telefone_tutor = $_POST["telefone_tutor"];

$nomeFoto = null;

if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
    $extensoesPermitidas = ["jpg", "jpeg", "png", "webp"];
    $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas)) {
        die("Formato não permitido. Use JPG, PNG ou WEBP.");
    }

    if ($_FILES["foto"]["size"] > 2 * 1024 * 1024) {
        die("Imagem muito grande (máximo 2MB).");
    }

    $nomeFoto = uniqid("pet_") . "." . $extensao;
    move_uploaded_file($_FILES["foto"]["tmp_name"], "uploads/" . $nomeFoto);
}

$sql = "INSERT INTO tb_pets (nome_pet, especie, raca, idade, nome_tutor, telefone_tutor, foto)
        VALUES ('$nome_pet', '$especie', '$raca', '$idade', '$nome_tutor', '$telefone_tutor', '$nomeFoto')";

if ($conexao->query($sql)) {
    echo "Pet cadastrado com sucesso!";
} else {
    echo "Erro ao cadastrar o pet!";
}

echo "<br><br><a href='cadastrar_pet.html'>Cadastrar outro pet</a> | <a href='listar_pets.php'>Ver lista de pets</a>";
?>
