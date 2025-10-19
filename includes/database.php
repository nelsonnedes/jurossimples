<?php
/**
 * Arquivo de conexão com o banco de dados
 * 
 * Gerencia a conexão com o banco de dados MySQL usando PDO
 */

class Database {
    private static $instance = null;
    private $connection;
    private $statement;
    
    /**
     * Construtor privado para implementar o padrão Singleton
     */
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET . ";port=" . DB_PORT;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            if (DEBUG) {
                die("Erro de conexão: " . $e->getMessage());
            } else {
                die("Erro ao conectar ao banco de dados. Por favor, tente novamente mais tarde.");
            }
        }
    }
    
    /**
     * Obtém uma instância da classe Database (Singleton)
     * 
     * @return Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Prepara uma consulta SQL
     * 
     * @param string $sql Consulta SQL
     * @return Database
     */
    public function query($sql) {
        $this->statement = $this->connection->prepare($sql);
        return $this;
    }
    
    /**
     * Vincula parâmetros à consulta
     * 
     * @param array $params Parâmetros para vincular
     * @return Database
     */
    public function bind($params) {
        if (!empty($params)) {
            foreach ($params as $param => $value) {
                $this->statement->bindValue(
                    is_numeric($param) ? $param + 1 : $param,
                    $value,
                    $this->getParamType($value)
                );
            }
        }
        return $this;
    }
    
    /**
     * Determina o tipo de parâmetro para vinculação
     * 
     * @param mixed $value Valor do parâmetro
     * @return int Tipo PDO
     */
    private function getParamType($value) {
        if (is_int($value)) {
            return PDO::PARAM_INT;
        } elseif (is_bool($value)) {
            return PDO::PARAM_BOOL;
        } elseif (is_null($value)) {
            return PDO::PARAM_NULL;
        } else {
            return PDO::PARAM_STR;
        }
    }
    
    /**
     * Executa a consulta preparada
     * 
     * @return bool
     */
    public function execute() {
        return $this->statement->execute();
    }
    
    /**
     * Executa a consulta e retorna um único registro
     * 
     * @param array $params Parâmetros para vincular
     * @return array|false
     */
    public function single($params = []) {
        $this->execute();
        return $this->statement->fetch();
    }
    
    /**
     * Executa a consulta e retorna todos os registros
     * 
     * @param array $params Parâmetros para vincular
     * @return array
     */
    public function resultSet($params = []) {
        $this->execute();
        return $this->statement->fetchAll();
    }
    
    /**
     * Retorna o número de linhas afetadas pela última consulta
     * 
     * @return int
     */
    public function rowCount() {
        return $this->statement->rowCount();
    }
    
    /**
     * Retorna o último ID inserido
     * 
     * @return string
     */
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
    
    /**
     * Inicia uma transação
     * 
     * @return bool
     */
    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }
    
    /**
     * Confirma uma transação
     * 
     * @return bool
     */
    public function commit() {
        return $this->connection->commit();
    }
    
    /**
     * Reverte uma transação
     * 
     * @return bool
     */
    public function rollBack() {
        return $this->connection->rollBack();
    }
    
    /**
     * Verifica se uma tabela existe no banco de dados
     * 
     * @param string $table Nome da tabela
     * @return bool
     */
    public function tableExists($table) {
        try {
            $result = $this->connection->query("SHOW TABLES LIKE '{$table}'");
            return $result->rowCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
}

/**
 * Função auxiliar para obter uma instância do banco de dados
 * 
 * @return Database
 */
function db() {
    return Database::getInstance();
}
?>