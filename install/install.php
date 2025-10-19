<?php
/**
 * Script de instalação do sistema Juros Simples
 * 
 * Este script realiza a instalação do banco de dados e configurações iniciais
 */

// Verifica se o sistema já está instalado
if (file_exists('../config/installed.php')) {
    header('Location: ../index.php');
    exit;
}

// Define constantes
define('BASE_PATH', dirname(__DIR__));
define('INSTALL_PATH', __DIR__);

// Inicializa variáveis
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$error = '';
$success = '';

// Processa o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($step) {
        case 1: // Verificação de requisitos
            $step = 2;
            break;
            
        case 2: // Configuração do banco de dados
            $db_host = $_POST['db_host'] ?? '';
            $db_name = $_POST['db_name'] ?? '';
            $db_user = $_POST['db_user'] ?? '';
            $db_pass = $_POST['db_pass'] ?? '';
            $db_port = $_POST['db_port'] ?? '3306';
            
            // Valida os campos
            if (empty($db_host) || empty($db_name) || empty($db_user)) {
                $error = 'Preencha todos os campos obrigatórios.';
            } else {
                // Tenta conectar ao banco de dados
                try {
                    $dsn = "mysql:host={$db_host};port={$db_port}";
                    $options = [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ];
                    
                    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
                    
                    // Cria o arquivo de configuração do banco de dados
                    $config_content = "<?php\n";
                    $config_content .= "// Configurações de banco de dados\n";
                    $config_content .= "define('DB_HOST', '{$db_host}');\n";
                    $config_content .= "define('DB_NAME', '{$db_name}');\n";
                    $config_content .= "define('DB_USER', '{$db_user}');\n";
                    $config_content .= "define('DB_PASS', '{$db_pass}');\n";
                    $config_content .= "define('DB_PORT', '{$db_port}');\n";
                    $config_content .= "define('DB_CHARSET', 'utf8mb4');\n";
                    
                    // Cria o diretório config se não existir
                    if (!is_dir(BASE_PATH . '/config')) {
                        mkdir(BASE_PATH . '/config', 0755, true);
                    }
                    
                    // Salva o arquivo de configuração
                    file_put_contents(BASE_PATH . '/config/database.php', $config_content);
                    
                    // Avança para o próximo passo
                    $step = 3;
                } catch (PDOException $e) {
                    $error = 'Erro ao conectar ao banco de dados: ' . $e->getMessage();
                }
            }
            break;
            
        case 3: // Instalação do banco de dados
            // Carrega o arquivo de configuração
            require_once BASE_PATH . '/config/database.php';
            
            try {
                // Conecta ao banco de dados
                $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT;
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                
                // Lê o arquivo SQL
                $sql = file_get_contents(INSTALL_PATH . '/database.sql');
                
                // Executa o script SQL
                $pdo->exec($sql);
                
                // Avança para o próximo passo
                $step = 4;
            } catch (PDOException $e) {
                $error = 'Erro ao instalar o banco de dados: ' . $e->getMessage();
            }
            break;
            
        case 4: // Configuração do administrador
            // Carrega o arquivo de configuração
            require_once BASE_PATH . '/config/database.php';
            
            $admin_name = $_POST['admin_name'] ?? '';
            $admin_email = $_POST['admin_email'] ?? '';
            $admin_password = $_POST['admin_password'] ?? '';
            $admin_password_confirm = $_POST['admin_password_confirm'] ?? '';
            $company_name = $_POST['company_name'] ?? '';
            $company_cnpj = $_POST['company_cnpj'] ?? '';
            
            // Valida os campos
            if (empty($admin_name) || empty($admin_email) || empty($admin_password) || empty($company_name)) {
                $error = 'Preencha todos os campos obrigatórios.';
            } elseif ($admin_password !== $admin_password_confirm) {
                $error = 'As senhas não conferem.';
            } elseif (strlen($admin_password) < 6) {
                $error = 'A senha deve ter pelo menos 6 caracteres.';
            } elseif (!filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email inválido.';
            } else {
                try {
                    // Conecta ao banco de dados
                    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4;port=" . DB_PORT;
                    $options = [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ];
                    
                    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                    
                    // Hash da senha
                    $password_hash = password_hash($admin_password, PASSWORD_DEFAULT);
                    
                    // Desativa verificação de chaves estrangeiras temporariamente
                    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
                    
                    // Limpa as tabelas
                    $pdo->exec("TRUNCATE TABLE usuarios_empresas");
                    $pdo->exec("TRUNCATE TABLE usuarios");
                    $pdo->exec("TRUNCATE TABLE empresas");
                    
                    // Reativa verificação de chaves estrangeiras
                    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
                    
                    // Insere o usuário administrador
                    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, role) VALUES (?, ?, ?, 'admin')");
                    $stmt->execute([$admin_name, $admin_email, $password_hash]);
                    $user_id = $pdo->lastInsertId();
                    
                    // Insere a empresa
                    $stmt = $pdo->prepare("INSERT INTO empresas (nome, cnpj) VALUES (?, ?)");
                    $stmt->execute([$company_name, $company_cnpj]);
                    $company_id = $pdo->lastInsertId();
                    
                    // Relaciona o usuário à empresa
                    $stmt = $pdo->prepare("INSERT INTO usuarios_empresas (usuario_id, empresa_id, permissao) VALUES (?, ?, 'admin')");
                    $stmt->execute([$user_id, $company_id]);
                    
                    // Cria o arquivo de instalação concluída
                    $installed_content = "<?php\n";
                    $installed_content .= "// Sistema instalado em " . date('Y-m-d H:i:s') . "\n";
                    $installed_content .= "define('INSTALLED', true);\n";
                    $installed_content .= "define('INSTALLED_DATE', '" . date('Y-m-d H:i:s') . "');\n";
                    
                    // Salva o arquivo de instalação concluída
                    file_put_contents(BASE_PATH . '/config/installed.php', $installed_content);
                    
                    // Avança para o próximo passo
                    $step = 5;
                } catch (PDOException $e) {
                    $error = 'Erro ao configurar o administrador: ' . $e->getMessage();
                }
            }
            break;
    }
}

// Verifica os requisitos do sistema
function checkRequirements() {
    $requirements = [
        'php_version' => [
            'name' => 'Versão do PHP',
            'required' => '7.4.0',
            'current' => PHP_VERSION,
            'status' => version_compare(PHP_VERSION, '7.4.0', '>=')
        ],
        'pdo_mysql' => [
            'name' => 'PDO MySQL',
            'required' => 'Habilitado',
            'current' => extension_loaded('pdo_mysql') ? 'Habilitado' : 'Não habilitado',
            'status' => extension_loaded('pdo_mysql')
        ],
        'mbstring' => [
            'name' => 'Mbstring',
            'required' => 'Habilitado',
            'current' => extension_loaded('mbstring') ? 'Habilitado' : 'Não habilitado',
            'status' => extension_loaded('mbstring')
        ],
        'json' => [
            'name' => 'JSON',
            'required' => 'Habilitado',
            'current' => extension_loaded('json') ? 'Habilitado' : 'Não habilitado',
            'status' => extension_loaded('json')
        ],
        'config_writable' => [
            'name' => 'Diretório config',
            'required' => 'Gravável',
            'current' => is_writable(BASE_PATH) ? 'Gravável' : 'Não gravável',
            'status' => is_writable(BASE_PATH)
        ]
    ];
    
    $all_passed = true;
    foreach ($requirements as $requirement) {
        if (!$requirement['status']) {
            $all_passed = false;
            break;
        }
    }
    
    return [
        'requirements' => $requirements,
        'all_passed' => $all_passed
    ];
}

// Verifica os requisitos
$requirements_check = checkRequirements();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalação - Juros Simples</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --text-color: #333;
            --text-muted: #7f8c8d;
            --border-color: #ddd;
            --bg-color: #fff;
            --bg-light: #f8f9fa;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.1);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 15px rgba(0,0,0,0.1);
            --border-radius: 0.5rem;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-light);
            color: var(--text-color);
            line-height: 1.6;
        }
        
        .install-container {
            max-width: 800px;
            margin: 2rem auto;
            background-color: var(--bg-color);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }
        
        .install-header {
            background-color: var(--primary-color);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }
        
        .install-header h1 {
            margin: 0;
            font-size: 1.8rem;
        }
        
        .install-body {
            padding: 2rem;
        }
        
        .install-footer {
            background-color: var(--bg-light);
            padding: 1rem 2rem;
            text-align: right;
            border-top: 1px solid var(--border-color);
        }
        
        .steps {
            display: flex;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
        }
        
        .step {
            flex: 1;
            text-align: center;
            padding: 0.5rem;
            position: relative;
        }
        
        .step.active {
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .step.completed {
            color: var(--secondary-color);
        }
        
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 50%;
            right: 0;
            width: 100%;
            height: 1px;
            background-color: var(--border-color);
            z-index: -1;
        }
        
        .step-number {
            display: inline-block;
            width: 30px;
            height: 30px;
            line-height: 30px;
            text-align: center;
            border-radius: 50%;
            background-color: var(--bg-light);
            border: 1px solid var(--border-color);
            margin-right: 0.5rem;
        }
        
        .step.active .step-number {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .step.completed .step-number {
            background-color: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
        }
        
        .requirement-item {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }
        
        .requirement-status {
            font-weight: bold;
        }
        
        .status-passed {
            color: var(--secondary-color);
        }
        
        .status-failed {
            color: var(--danger-color);
        }
        
        .form-group label {
            font-weight: 500;
        }
        
        .completed-message {
            text-align: center;
            padding: 2rem 0;
        }
        
        .completed-icon {
            font-size: 5rem;
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="install-header">
            <h1>Instalação do Sistema Juros Simples</h1>
        </div>
        
        <div class="install-body">
            <div class="steps">
                <div class="step <?= $step >= 1 ? 'active' : '' ?> <?= $step > 1 ? 'completed' : '' ?>">
                    <span class="step-number"><?= $step > 1 ? '<i class="fas fa-check"></i>' : '1' ?></span>
                    <span class="step-name">Requisitos</span>
                </div>
                <div class="step <?= $step >= 2 ? 'active' : '' ?> <?= $step > 2 ? 'completed' : '' ?>">
                    <span class="step-number"><?= $step > 2 ? '<i class="fas fa-check"></i>' : '2' ?></span>
                    <span class="step-name">Banco de Dados</span>
                </div>
                <div class="step <?= $step >= 3 ? 'active' : '' ?> <?= $step > 3 ? 'completed' : '' ?>">
                    <span class="step-number"><?= $step > 3 ? '<i class="fas fa-check"></i>' : '3' ?></span>
                    <span class="step-name">Instalação</span>
                </div>
                <div class="step <?= $step >= 4 ? 'active' : '' ?> <?= $step > 4 ? 'completed' : '' ?>">
                    <span class="step-number"><?= $step > 4 ? '<i class="fas fa-check"></i>' : '4' ?></span>
                    <span class="step-name">Configuração</span>
                </div>
                <div class="step <?= $step >= 5 ? 'active' : '' ?>">
                    <span class="step-number"><?= $step > 5 ? '<i class="fas fa-check"></i>' : '5' ?></span>
                    <span class="step-name">Concluído</span>
                </div>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $success ?>
                </div>
            <?php endif; ?>
            
            <?php if ($step === 1): ?>
                <h3>Verificação de Requisitos</h3>
                <p>O sistema verificará se seu servidor atende aos requisitos mínimos para a instalação.</p>
                
                <div class="requirements">
                    <?php foreach ($requirements_check['requirements'] as $key => $requirement): ?>
                        <div class="requirement-item">
                            <div class="requirement-info">
                                <strong><?= $requirement['name'] ?></strong>
                                <div class="text-muted">Requerido: <?= $requirement['required'] ?></div>
                            </div>
                            <div class="requirement-status <?= $requirement['status'] ? 'status-passed' : 'status-failed' ?>">
                                <?= $requirement['current'] ?>
                                <?php if ($requirement['status']): ?>
                                    <i class="fas fa-check-circle"></i>
                                <?php else: ?>
                                    <i class="fas fa-times-circle"></i>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <form method="post" action="?step=1" class="mt-4">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary" <?= !$requirements_check['all_passed'] ? 'disabled' : '' ?>>
                            Continuar <i class="fas fa-arrow-right"></i>
                        </button>
                        <?php if (!$requirements_check['all_passed']): ?>
                            <div class="text-danger mt-2">
                                <i class="fas fa-exclamation-triangle"></i> Corrija os requisitos não atendidos antes de continuar.
                            </div>
                        <?php endif; ?>
                    </div>
                </form>
            <?php elseif ($step === 2): ?>
                <h3>Configuração do Banco de Dados</h3>
                <p>Informe os dados de acesso ao banco de dados MySQL.</p>
                
                <form method="post" action="?step=2">
                    <div class="form-group">
                        <label for="db_host">Servidor</label>
                        <input type="text" class="form-control" id="db_host" name="db_host" value="localhost" required>
                        <small class="form-text text-muted">Geralmente é "localhost" ou o endereço IP do servidor de banco de dados.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="db_name">Nome do Banco de Dados</label>
                        <input type="text" class="form-control" id="db_name" name="db_name" value="juros_simples" required>
                        <small class="form-text text-muted">O banco de dados será criado automaticamente se não existir.</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="db_user">Usuário</label>
                                <input type="text" class="form-control" id="db_user" name="db_user" value="root" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="db_pass">Senha</label>
                                <input type="password" class="form-control" id="db_pass" name="db_pass">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="db_port">Porta</label>
                        <input type="text" class="form-control" id="db_port" name="db_port" value="3306">
                        <small class="form-text text-muted">A porta padrão do MySQL é 3306.</small>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            Continuar <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            <?php elseif ($step === 3): ?>
                <h3>Instalação do Banco de Dados</h3>
                <p>O sistema irá criar as tabelas necessárias no banco de dados.</p>
                
                <form method="post" action="?step=3">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> Este processo pode levar alguns minutos. Não feche ou atualize a página.
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            Instalar Banco de Dados <i class="fas fa-database"></i>
                        </button>
                    </div>
                </form>
            <?php elseif ($step === 4): ?>
                <h3>Configuração do Administrador</h3>
                <p>Configure o usuário administrador e a empresa principal.</p>
                
                <form method="post" action="?step=4">
                    <h4 class="mt-4">Dados do Administrador</h4>
                    <div class="form-group">
                        <label for="admin_name">Nome Completo</label>
                        <input type="text" class="form-control" id="admin_name" name="admin_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="admin_email">Email</label>
                        <input type="email" class="form-control" id="admin_email" name="admin_email" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="admin_password">Senha</label>
                                <input type="password" class="form-control" id="admin_password" name="admin_password" required>
                                <small class="form-text text-muted">Mínimo de 6 caracteres.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="admin_password_confirm">Confirmar Senha</label>
                                <input type="password" class="form-control" id="admin_password_confirm" name="admin_password_confirm" required>
                            </div>
                        </div>
                    </div>
                    
                    <h4 class="mt-4">Dados da Empresa</h4>
                    <div class="form-group">
                        <label for="company_name">Nome da Empresa</label>
                        <input type="text" class="form-control" id="company_name" name="company_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="company_cnpj">CNPJ</label>
                        <input type="text" class="form-control" id="company_cnpj" name="company_cnpj">
                        <small class="form-text text-muted">Opcional. Formato: 00.000.000/0000-00</small>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            Finalizar Instalação <i class="fas fa-check"></i>
                        </button>
                    </div>
                </form>
            <?php elseif ($step === 5): ?>
                <div class="completed-message">
                    <div class="completed-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Instalação Concluída!</h3>
                    <p>O sistema Juros Simples foi instalado com sucesso.</p>
                    <p>Você pode agora acessar o sistema e começar a utilizá-lo.</p>
                    <a href="../index.php" class="btn btn-primary btn-lg mt-3">
                        <i class="fas fa-sign-in-alt"></i> Acessar o Sistema
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="install-footer">
            <div class="text-muted">Juros Simples - Sistema de Gestão Financeira</div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Máscara para CNPJ
        $(document).ready(function() {
            $('#company_cnpj').on('input', function() {
                let value = $(this).val();
                value = value.replace(/\D/g, '');
                
                if (value.length <= 2) {
                    value = value;
                } else if (value.length <= 5) {
                    value = value.substring(0, 2) + '.' + value.substring(2);
                } else if (value.length <= 8) {
                    value = value.substring(0, 2) + '.' + value.substring(2, 5) + '.' + value.substring(5);
                } else if (value.length <= 12) {
                    value = value.substring(0, 2) + '.' + value.substring(2, 5) + '.' + value.substring(5, 8) + '/' + value.substring(8);
                } else {
                    value = value.substring(0, 2) + '.' + value.substring(2, 5) + '.' + value.substring(5, 8) + '/' + value.substring(8, 12) + '-' + value.substring(12, 14);
                }
                
                $(this).val(value);
            });
        });
    </script>
</body>
</html>