<?php
include "conexao.php";

$pesquisa = $_GET["pesquisa"] ?? "";

$sql = "SELECT * FROM tb_pets
        WHERE nome_pet LIKE '%$pesquisa%' OR nome_tutor LIKE '%$pesquisa%'";

$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pets Cadastrados | Pet Shop Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Pet Shop Bicho Bom</h1>
        <p class="subtitulo">Pets cadastrados no sistema 🐾</p>

        <div class="formulario">
            <h2>Lista de Pets</h2>
            <form action="listar_pets.php" method="GET">
                <input type="text" name="pesquisa" value="<?php echo htmlspecialchars($pesquisa); ?>" placeholder="Buscar por nome do pet ou do tutor">
                <button type="submit">Pesquisar</button>
                <br><br>
                <a href="listar_pets.php">Limpar</a>
            </form>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Pet</th>
                    <th>Espécie / Raça</th>
                    <th>Idade</th>
                    <th>Tutor</th>
                    <th>Telefone</th>
                    <th>Ação</th>
                </tr>

                <?php while ($pet = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>
                    <tr>
                        <td><?php echo $pet["id"]; ?></td>
                        <td>
                            <?php if ($pet["foto"]): ?>
                                <img width="70px" src="uploads/<?php echo htmlspecialchars($pet["foto"]); ?>">
                            <?php else: ?>
                                <span>Sem foto</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($pet["nome_pet"]); ?></td>
                        <td><?php echo htmlspecialchars($pet["especie"] . " - " . $pet["raca"]); ?></td>
                        <td><?php echo htmlspecialchars($pet["idade"]); ?></td>
                        <td><?php echo htmlspecialchars($pet["nome_tutor"]); ?></td>
                        <td><?php echo htmlspecialchars($pet["telefone_tutor"]); ?></td>
                        <td>
                            <a href="editar_pet.php?id=<?php echo $pet["id"]; ?>">Editar</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

            <br>
            <a href="cadastrar_pet.html">Cadastrar Novo Pet</a> | 
            <a href="index.php">Voltar ao Painel</a>
        </div>
    </div>
</body>
</html>
