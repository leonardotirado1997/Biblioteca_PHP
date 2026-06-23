<?php

/*
 * listar_livros.php
 * Exibe todos os livros cadastrados em uma tabela.
 * Conceitos: MySQL SELECT (READ do CRUD), loop while
 */

// Protege a página: só usuários logados podem listar livros
include("verificar_sessao.php");

// Inclui a conexão com o banco de dados
include("conexao.php");

// Consulta SQL que busca todos os livros da tabela
$sql = "SELECT * FROM livros";

// Executa a consulta e guarda o resultado
$resultado = mysqli_query($conexao, $sql);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Livros - Biblioteca</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Container mais largo para acomodar a tabela -->
    <div class="container container-largo">

        <h1>Listagem de Livros</h1>
        <p class="subtitulo">Todos os livros cadastrados no sistema.</p>

        <!-- Tabela estilizada com os dados dos livros -->
        <table class="tabela-livros">

            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>

            <?php
            // Loop while percorre cada linha retornada pela consulta SQL
            while ($livro = mysqli_fetch_assoc($resultado)) {
            ?>

            <tr>
                <td><?php echo $livro['id']; ?></td>
                <td><?php echo $livro['titulo']; ?></td>
                <td><?php echo $livro['autor']; ?></td>
                <td><?php echo $livro['status']; ?></td>
                <td class="acoes">

                    <!-- Link para editar o livro (envia o ID pela URL com ?id=) -->
                    <a href="editar_livro.php?id=<?php echo $livro['id']; ?>" class="link-editar">
                        Editar
                    </a>

                    <!-- Link para excluir com confirmação JavaScript -->
                    <a href="excluir_livro.php?id=<?php echo $livro['id']; ?>"
                       class="link-excluir"
                       onclick="return confirm('Tem certeza que deseja excluir este livro?')">
                        Excluir
                    </a>

                </td>
            </tr>

            <?php } ?>

        </table>

        <!-- Botão de voltar para o painel principal -->
        <a href="painel.php" class="btn btn-voltar">Voltar para Painel</a>

    </div>

</body>
</html>
