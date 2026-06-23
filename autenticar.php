<?php

/*
 * autenticar.php
 * Verifica se o email e senha informados estão corretos.
 * Conceitos: session_start, SELECT no MySQL, password_verify
 */

// Inicia a sessão do usuário
// A sessão permite guardar dados do usuário logado entre as páginas
session_start();

// Inclui a conexão com o banco de dados
include("conexao.php");

// Recebe o email e a senha digitados no formulário de login
$email = $_POST['email'];
$senha = $_POST['senha'];

// =============================================
// CONSULTA NO BANCO (READ do CRUD)
// Busca o usuário pelo email informado
// =============================================

// Monta a consulta SQL SELECT
$sql = "SELECT * FROM usuarios WHERE email = '$email'";

// Executa a consulta e guarda o resultado
$resultado = mysqli_query($conexao, $sql);

// mysqli_fetch_assoc() transforma a linha do resultado em um array associativo
$usuario = mysqli_fetch_assoc($resultado);

// =============================================
// VERIFICAÇÃO DA SENHA
// =============================================

// Verifica se o usuário foi encontrado E se a senha está correta
// password_verify() compara a senha digitada com o hash salvo no banco
if ($usuario && password_verify($senha, $usuario['senha'])) {

    // Login bem-sucedido: guarda o nome do usuário na sessão
    $_SESSION['nome'] = $usuario['nome'];

    // Redireciona para o painel principal
    header("Location: painel.php");
    exit();

} else {

    // Login inválido: redireciona de volta para login com mensagem de erro
    header("Location: login.php?erro=login");
    exit();

}

?>
