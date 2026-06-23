<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- Configuração de caracteres para acentuação correta -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário - Biblioteca</title>

    <!-- Arquivo CSS único do projeto -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Container centralizado com estilo definido no CSS -->
    <div class="container">

        <h1>Cadastro de Usuário</h1>
        <p class="subtitulo">Crie sua conta para acessar o sistema da biblioteca.</p>

        <?php
        // Verifica se veio uma mensagem de erro pela URL (ex: ?erro=email)
        // $_GET lê parâmetros enviados na URL
        if (isset($_GET['erro']) && $_GET['erro'] === 'email') {
            echo '<div class="mensagem-erro">Este email já está cadastrado.</div>';
        }
        ?>

        <!-- Formulário envia os dados para salvar_usuario.php via método POST -->
        <form action="salvar_usuario.php" method="POST">

            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Digite seu email" required>
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
            </div>

            <button type="submit" class="btn btn-block">Cadastrar</button>

        </form>

        <!-- Navegação: link para quem já tem conta -->
        <div class="nav-links">
            <p>Já tem conta? <a href="login.php">Fazer login</a></p>
        </div>

        <!-- Botão de voltar para a tela de login -->
        <a href="login.php" class="btn btn-voltar">Voltar para Login</a>

        <!-- Dica didática sobre o fluxo do sistema -->
        <div class="dica-navegacao">
            <strong>Fluxo:</strong> Cadastro → Login → Painel → Gerenciar Livros
        </div>

    </div>

</body>
</html>
