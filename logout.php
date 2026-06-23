<?php

/*
 * logout.php
 * Encerra a sessão do usuário de forma segura.
 * Conceitos: session_destroy, limpeza de cookies, headers anti-cache
 */

// Inicia a sessão para poder destruí-la
session_start();

// Limpa todas as variáveis da sessão (nome, etc.)
$_SESSION = array();

// Remove o cookie de sessão do navegador (se existir)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destrói completamente a sessão no servidor
session_destroy();

// Cabeçalhos que impedem o navegador de usar páginas em cache
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Redireciona para a página de login
header("Location: login.php");
exit();

?>
