<?php
/**
 * Juros Simples - Sistema de Gestão Financeira
 * 
 * Funções auxiliares para gerenciamento de sessão
 * 
 * @version 1.0.0
 */

/**
 * Define uma mensagem flash para ser exibida na próxima requisição
 * 
 * @param string $name Nome da mensagem
 * @param string $message Conteúdo da mensagem
 * @param string $type Tipo da mensagem (success, danger, warning, info)
 * @return void
 */
function setFlashMessage($name, $message, $type = 'info') {
    if (isset($_SESSION['flash_messages'])) {
        $_SESSION['flash_messages'][$name] = [
            'message' => $message,
            'type' => $type
        ];
    } else {
        $_SESSION['flash_messages'] = [
            $name => [
                'message' => $message,
                'type' => $type
            ]
        ];
    }
}

/**
 * Verifica se existe uma mensagem flash
 * 
 * @param string $name Nome da mensagem
 * @return bool
 */
function hasFlashMessage($name) {
    return isset($_SESSION['flash_messages'][$name]);
}

/**
 * Obtém uma mensagem flash e a remove da sessão
 * 
 * @param string $name Nome da mensagem
 * @return array|null
 */
function getFlashMessage($name) {
    if (isset($_SESSION['flash_messages'][$name])) {
        $flash = $_SESSION['flash_messages'][$name];
        unset($_SESSION['flash_messages'][$name]);
        return $flash;
    }
    return null;
}

/**
 * Exibe todas as mensagens flash e as remove da sessão
 * 
 * @return void
 */
function displayFlashMessages() {
    if (isset($_SESSION['flash_messages']) && !empty($_SESSION['flash_messages'])) {
        foreach ($_SESSION['flash_messages'] as $name => $flash) {
            echo '<div class="alert alert-' . $flash['type'] . ' alert-dismissible fade show" role="alert">';
            echo $flash['message'];
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>';
            echo '</div>';
            unset($_SESSION['flash_messages'][$name]);
        }
    }
}

/**
 * Gera um token CSRF
 * 
 * @return string
 */
function generateCsrfToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifica se o token CSRF é válido
 * 
 * @param string $token Token a ser verificado
 * @return bool
 */
function validateCsrfToken($token) {
    if (isset($_SESSION['csrf_token']) && $token === $_SESSION['csrf_token']) {
        return true;
    }
    return false;
}