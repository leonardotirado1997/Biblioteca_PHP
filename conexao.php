<?php

/*
 * conexao.php
 * Arquivo responsável por conectar o PHP ao banco de dados MySQL.
 * É incluído (include) em outras páginas que precisam acessar o banco.
 */

// mysqli_connect() estabelece a conexão com o MySQL
// Parâmetros: host, usuário, senha, nome do banco
$conexao = mysqli_connect(
    "localhost",   // Servidor do banco (geralmente localhost)
    "root",        // Usuário do MySQL
    "root",        // Senha do MySQL
    "biblioteca"   // Nome do banco de dados
);

// Verifica se a conexão foi bem-sucedida
if (!$conexao) {
    // Se falhar, exibe mensagem de erro e encerra o script
    die("Erro na conexão: " . mysqli_connect_error());
}

?>
