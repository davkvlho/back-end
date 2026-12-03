
<?php
include "conexao.php";

$pesquisa = $_GET["pesquisa"] ?? "";

$sql = "SELECT * FROM tb_produtos
        WHERE nome LIKE '%$pesquisa%'";

$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <img src="uploads/logo.png" width="200px">

        <h1>Bicho Bom</h1>
        <p class="subtitulo">Produtos pet cadastrados na loja</p>

        <div class="formulario">

            <h2>Lista de Produtos</h2>
            <form action="listar.php" method="GET">
                <input type="text" name="pesquisa" value="<?php echo htmlspecialchars($pesquisa); ?>" placeholder="Digite o nome do produto pet">
                <button type="submit">Pesquisar</button>
                <br><br>
                <a href="listar.php">Limpar</a>
            </form>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Imagem</th>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Quantidade</th>
                    <th>Ação</th>
                </tr>

                <?php while ($produto = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>

                    <tr>
                        <td><?php echo $produto["id"]; ?></td>
                        <td>
                            <?php if ($produto["imagem"]): ?>
                                <img width="70px" src="uploads/<?php echo htmlspecialchars($produto["imagem"]); ?>">
                            <?php else: ?>
                                <span>Sem imagem</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($produto["nome"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["categoria"]); ?></td>
                        <td>R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?></td>
                        <td><?php echo $produto["qtd"]; ?></td>
                        <td>
                            <a href="editar.php?id=<?php echo $produto["id"]; ?>">
                                Editar
                            </a>
                            |
                            <a href="excluir.php?id=<?php echo $produto["id"]; ?>"
                            onclick="return confirm('Deseja mesmo excluir este produto?')">
                                Excluir
                            </a>
                        </td>
                    </tr>

                <?php } ?>

            </table>

            <br>
            <a href="cadastro_servicos.html" class="botao">Cadastrar Novo Produto</a> | 
            <a href="index.php" class="botao">Voltar ao Painel</a>

        </div>

    </div>

</body>
</html>
