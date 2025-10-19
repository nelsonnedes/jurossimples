<?php
// Forçar exibição de erros
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Resto do código...
/**
 * Juros Simples - Sistema de Gestão Financeira
 * 
 * Arquivo principal que inicializa a aplicação
 * 
 * @version 1.0.0
 */

// Inicializa a sessão
session_start();

// Configurações do sistema
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'helpers/auth_helper.php';
require_once 'helpers/session_helper.php';

// Verifica se o usuário está autenticado
$loggedIn = isLoggedIn();

// Define a página atual
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Se não estiver logado, redireciona para login
if (!$loggedIn && $page != 'login' && $page != 'register' && $page != 'recover_password') {
    $page = 'login';
}

// Cabeçalho HTML
include 'templates/header.php';

// Se for uma requisição AJAX, não carrega o layout completo
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

if (!$isAjax) {
    // Carrega o menu lateral se estiver logado
    if ($loggedIn) {
        include 'templates/sidebar.php';
    }
    
    // Abre o container principal
    echo '<div class="main-content" id="main-content">';
}

// Carrega a página solicitada
switch ($page) {
    case 'login':
        include 'pages/login.php';
        break;
    case 'register':
        include 'pages/register.php';
        break;
    case 'recover_password':
        include 'pages/recover_password.php';
        break;
    case 'dashboard':
        include 'pages/dashboard.php';
        break;
    case 'lancamentos':
        include 'pages/lancamentos.php';
        break;
    case 'cadastros':
        include 'pages/cadastros.php';
        break;
    case 'relatorios':
        include 'pages/relatorios.php';
        break;
    case 'configuracoes':
        include 'pages/configuracoes.php';
        break;
    case 'empresas':
        include 'pages/empresas.php';
        break;
    default:
        include 'pages/404.php';
        break;
}

if (!$isAjax) {
    // Fecha o container principal
    echo '</div>';
    
    // Rodapé
    include 'templates/footer.php';
}
?>