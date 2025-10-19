<?php
/**
 * Funções auxiliares do sistema
 */

/**
 * Retorna as iniciais do nome do usuário logado
 * @return string
 */
function getUserInitials() {
    if (!isset($_SESSION['user_name'])) {
        return 'US';
    }
    
    $name = $_SESSION['user_name'];
    $words = explode(' ', $name);
    $initials = '';
    
    if (count($words) >= 2) {
        $initials = mb_substr($words[0], 0, 1) . mb_substr($words[count($words) - 1], 0, 1);
    } else {
        $initials = mb_substr($name, 0, 2);
    }
    
    return mb_strtoupper($initials);
}

/**
 * Retorna o nome do usuário logado
 * @return string
 */
function getUserName() {
    return $_SESSION['user_name'] ?? 'Usuário';
}

/**
 * Formata um valor monetário
 * @param float $value
 * @param bool $showSymbol
 * @return string
 */
function formatMoney($value, $showSymbol = true) {
    $formatted = number_format($value, 2, ',', '.');
    return $showSymbol ? 'R$ ' . $formatted : $formatted;
}

/**
 * Formata uma data no padrão brasileiro
 * @param string $date
 * @param bool $showTime
 * @return string
 */
function formatDate($date, $showTime = false) {
    if (empty($date)) {
        return '';
    }
    
    $timestamp = strtotime($date);
    
    if ($showTime) {
        return date('d/m/Y H:i', $timestamp);
    }
    
    return date('d/m/Y', $timestamp);
}

/**
 * Converte uma data no formato brasileiro para o formato do banco de dados
 * @param string $date
 * @return string
 */
function dateToDatabase($date) {
    if (empty($date)) {
        return null;
    }
    
    $parts = explode('/', $date);
    if (count($parts) !== 3) {
        return $date;
    }
    
    return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
}

/**
 * Limpa uma string removendo caracteres especiais
 * @param string $string
 * @return string
 */
function cleanString($string) {
    return preg_replace('/[^a-zA-Z0-9]/', '', $string);
}

/**
 * Gera um slug a partir de uma string
 * @param string $string
 * @return string
 */
function slugify($string) {
    $string = preg_replace('/[\s\W-]+/', '-', mb_strtolower($string));
    $string = trim($string, '-');
    return $string;
}

/**
 * Verifica se o usuário está logado
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Verifica se o usuário tem permissão para acessar uma funcionalidade
 * @param string $permission
 * @return bool
 */
function hasPermission($permission) {
    if (!isset($_SESSION['user_permissions'])) {
        return false;
    }
    
    return in_array($permission, $_SESSION['user_permissions']);
}

/**
 * Redireciona para uma URL
 * @param string $url
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Gera um token CSRF
 * @return string
 */
function generateCsrfToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    return $_SESSION['csrf_token'];
}

/**
 * Verifica se um token CSRF é válido
 * @param string $token
 * @return bool
 */
function validateCsrfToken($token) {
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Retorna a empresa atual selecionada
 * @return array|null
 */
function getCurrentCompany() {
    if (!isset($_SESSION['current_company_id'])) {
        return null;
    }
    
    $companyId = $_SESSION['current_company_id'];
    
    try {
        $db = getConnection();
        $stmt = $db->prepare("SELECT * FROM empresas WHERE id = :id");
        $stmt->bindParam(':id', $companyId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erro ao buscar empresa atual: " . $e->getMessage());
        return null;
    }
}

/**
 * Retorna a lista de empresas do usuário
 * @return array
 */
function getUserCompanies() {
    if (!isset($_SESSION['user_id'])) {
        return [];
    }
    
    $userId = $_SESSION['user_id'];
    
    try {
        $db = getConnection();
        $stmt = $db->prepare("
            SELECT e.* 
            FROM empresas e
            JOIN usuarios_empresas ue ON e.id = ue.empresa_id
            WHERE ue.usuario_id = :user_id
            ORDER BY e.nome
        ");
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erro ao buscar empresas do usuário: " . $e->getMessage());
        return [];
    }
}

/**
 * Calcula juros simples
 * @param float $principal
 * @param float $rate
 * @param int $time
 * @return float
 */
function calcularJurosSimples($principal, $rate, $time) {
    // Converte a taxa para decimal (se estiver em percentual)
    $rateDecimal = $rate / 100;
    
    // Calcula o juros simples
    $juros = $principal * $rateDecimal * $time;
    
    return $juros;
}

/**
 * Calcula o montante com juros simples
 * @param float $principal
 * @param float $rate
 * @param int $time
 * @return float
 */
function calcularMontanteJurosSimples($principal, $rate, $time) {
    $juros = calcularJurosSimples($principal, $rate, $time);
    return $principal + $juros;
}

/**
 * Calcula juros compostos
 * @param float $principal
 * @param float $rate
 * @param int $time
 * @return float
 */
function calcularJurosCompostos($principal, $rate, $time) {
    // Converte a taxa para decimal (se estiver em percentual)
    $rateDecimal = $rate / 100;
    
    // Calcula o montante com juros compostos
    $montante = $principal * pow(1 + $rateDecimal, $time);
    
    // Calcula o juros
    $juros = $montante - $principal;
    
    return $juros;
}

/**
 * Calcula o montante com juros compostos
 * @param float $principal
 * @param float $rate
 * @param int $time
 * @return float
 */
function calcularMontanteJurosCompostos($principal, $rate, $time) {
    // Converte a taxa para decimal (se estiver em percentual)
    $rateDecimal = $rate / 100;
    
    // Calcula o montante com juros compostos
    return $principal * pow(1 + $rateDecimal, $time);
}

/**
 * Registra um log no sistema
 * @param string $action
 * @param string $description
 * @param int $userId
 * @return bool
 */
function logActivity($action, $description, $userId = null) {
    if ($userId === null && isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
    }
    
    try {
        $db = getConnection();
        $stmt = $db->prepare("
            INSERT INTO logs (usuario_id, acao, descricao, data_hora, ip)
            VALUES (:usuario_id, :acao, :descricao, NOW(), :ip)
        ");
        
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        
        $stmt->bindParam(':usuario_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':acao', $action, PDO::PARAM_STR);
        $stmt->bindParam(':descricao', $description, PDO::PARAM_STR);
        $stmt->bindParam(':ip', $ip, PDO::PARAM_STR);
        
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Erro ao registrar log: " . $e->getMessage());
        return false;
    }
}

/**
 * Verifica se uma requisição é AJAX
 * @return bool
 */
function isAjaxRequest() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

/**
 * Retorna uma resposta JSON
 * @param array $data
 */
function jsonResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Sanitiza dados de entrada
 * @param mixed $data
 * @return mixed
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = sanitizeInput($value);
        }
    } else {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
    
    return $data;
}

/**
 * Verifica se uma string é uma data válida no formato brasileiro
 * @param string $date
 * @return bool
 */
function isValidDate($date) {
    if (empty($date)) {
        return false;
    }
    
    $pattern = '/^[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/';
    if (!preg_match($pattern, $date)) {
        return false;
    }
    
    list($day, $month, $year) = explode('/', $date);
    
    return checkdate((int)$month, (int)$day, (int)$year);
}

/**
 * Verifica se uma string é um CPF válido
 * @param string $cpf
 * @return bool
 */
function isValidCPF($cpf) {
    // Remove caracteres não numéricos
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    
    // Verifica se o CPF tem 11 dígitos
    if (strlen($cpf) != 11) {
        return false;
    }
    
    // Verifica se todos os dígitos são iguais
    if (preg_match('/^(\d)\1+$/', $cpf)) {
        return false;
    }
    
    // Calcula o primeiro dígito verificador
    $sum = 0;
    for ($i = 0; $i < 9; $i++) {
        $sum += (int)$cpf[$i] * (10 - $i);
    }
    $remainder = $sum % 11;
    $digit1 = $remainder < 2 ? 0 : 11 - $remainder;
    
    // Verifica o primeiro dígito verificador
    if ($digit1 != (int)$cpf[9]) {
        return false;
    }
    
    // Calcula o segundo dígito verificador
    $sum = 0;
    for ($i = 0; $i < 10; $i++) {
        $sum += (int)$cpf[$i] * (11 - $i);
    }
    $remainder = $sum % 11;
    $digit2 = $remainder < 2 ? 0 : 11 - $remainder;
    
    // Verifica o segundo dígito verificador
    return $digit2 == (int)$cpf[10];
}

/**
 * Verifica se uma string é um CNPJ válido
 * @param string $cnpj
 * @return bool
 */
function isValidCNPJ($cnpj) {
    // Remove caracteres não numéricos
    $cnpj = preg_replace('/[^0-9]/', '', $cnpj);
    
    // Verifica se o CNPJ tem 14 dígitos
    if (strlen($cnpj) != 14) {
        return false;
    }
    
    // Verifica se todos os dígitos são iguais
    if (preg_match('/^(\d)\1+$/', $cnpj)) {
        return false;
    }
    
    // Calcula o primeiro dígito verificador
    $sum = 0;
    $weight = 5;
    for ($i = 0; $i < 12; $i++) {
        $sum += (int)$cnpj[$i] * $weight;
        $weight = ($weight == 2) ? 9 : $weight - 1;
    }
    $remainder = $sum % 11;
    $digit1 = $remainder < 2 ? 0 : 11 - $remainder;
    
    // Verifica o primeiro dígito verificador
    if ($digit1 != (int)$cnpj[12]) {
        return false;
    }
    
    // Calcula o segundo dígito verificador
    $sum = 0;
    $weight = 6;
    for ($i = 0; $i < 13; $i++) {
        $sum += (int)$cnpj[$i] * $weight;
        $weight = ($weight == 2) ? 9 : $weight - 1;
    }
    $remainder = $sum % 11;
    $digit2 = $remainder < 2 ? 0 : 11 - $remainder;
    
    // Verifica o segundo dígito verificador
    return $digit2 == (int)$cnpj[13];
}