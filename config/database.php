<?php
/**
 * Configurações de conexão com o banco de dados
 */

// Parâmetros de conexão
define('DB_HOST', 'localhost');
define('DB_NAME', 'juros_simples');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Função para obter conexão PDO com o banco de dados
 * 
 * @return PDO Objeto de conexão com o banco de dados
 */
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Em produção, registre o erro em um arquivo de log em vez de exibi-lo
        die("Erro de conexão: " . $e->getMessage());
    }
}
?>