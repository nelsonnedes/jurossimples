<?php
/**
 * Juros Simples - Sistema de Gestão Financeira
 * 
 * Funções auxiliares para autenticação
 * 
 * @version 1.0.0
 */

/**
 * Verifica se o usuário está logado
 * 
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Verifica se o usuário tem permissão de administrador
 * 
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Obtém o ID do usuário logado
 * 
 * @return int|null
 */
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Obtém o nome do usuário logado
 * 
 * @return string|null
 */
function getUserName() {
    return $_SESSION['user_name'] ?? null;
}

/**
 * Obtém o email do usuário logado
 * 
 * @return string|null
 */
function getUserEmail() {
    return $_SESSION['user_email'] ?? null;
}

/**
 * Obtém o ID da empresa atual
 * 
 * @return int|null
 */
function getCurrentCompanyId() {
    return $_SESSION['current_company_id'] ?? null;
}

/**
 * Obtém o nome da empresa atual
 * 
 * @return string|null
 */
function getCurrentCompanyName() {
    return $_SESSION['current_company_name'] ?? null;
}

/**
 * Define a empresa atual
 * 
 * @param int $company_id
 * @param string $company_name
 * @return void
 */
function setCurrentCompany($company_id, $company_name) {
    $_SESSION['current_company_id'] = $company_id;
    $_SESSION['current_company_name'] = $company_name;
}

/**
 * Verifica se o usuário tem acesso à empresa
 * 
 * @param int $company_id
 * @return bool
 */
function hasCompanyAccess($company_id) {
    global $pdo;
    
    $user_id = getUserId();
    if (!$user_id) return false;
    
    // Administradores têm acesso a todas as empresas
    if (isAdmin()) return true;
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios_empresas WHERE usuario_id = ? AND empresa_id = ?");
    $stmt->execute([$user_id, $company_id]);
    
    return $stmt->fetchColumn() > 0;
}