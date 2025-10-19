<?php
/**
 * API Handler
 * 
 * Processa todas as requisições de API do sistema
 */

// Verifica se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode(['error' => 'Método não permitido']);
    exit;
}

// Obtém o endpoint da API
$request_uri = $_SERVER['REQUEST_URI'];
$base_path = dirname($_SERVER['SCRIPT_NAME']);
$api_path = str_replace($base_path . '/api/', '', $request_uri);
$endpoint = strtok($api_path, '?');

// Verifica o token CSRF (exceto para login)
if ($endpoint !== 'auth/login' && !validateCsrfToken()) {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['error' => 'Token CSRF inválido']);
    exit;
}

// Processa o endpoint
switch ($endpoint) {
    case 'auth/login':
        handleLogin();
        break;
        
    case 'auth/logout':
        handleLogout();
        break;
        
    case 'lancamentos/listar':
        handleListarLancamentos();
        break;
        
    case 'lancamentos/adicionar':
        handleAdicionarLancamento();
        break;
        
    case 'lancamentos/editar':
        handleEditarLancamento();
        break;
        
    case 'lancamentos/excluir':
        handleExcluirLancamento();
        break;
        
    case 'calculadora/calcular':
        handleCalcularJuros();
        break;
        
    case 'empresas/listar':
        handleListarEmpresas();
        break;
        
    case 'empresas/mudar':
        handleMudarEmpresa();
        break;
        
    default:
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['error' => 'Endpoint não encontrado']);
        exit;
}

/**
 * Processa o login do usuário
 */
function handleLogin() {
    $email = sanitizeInput($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    
    // Simulação de login para desenvolvimento
    if ($email === 'demo@example.com' && $senha === 'demo123') {
        $_SESSION['user'] = [
            'id' => 1,
            'name' => 'Usuário Demonstração',
            'email' => 'demo@example.com',
            'role' => 'admin',
            'avatar' => null
        ];
        
        // Empresas do usuário (simulação)
        $_SESSION['companies'] = [
            [
                'id' => 1,
                'name' => 'Empresa Principal',
                'cnpj' => '12.345.678/0001-90',
                'logo' => null
            ],
            [
                'id' => 2,
                'name' => 'Empresa Secundária',
                'cnpj' => '98.765.432/0001-10',
                'logo' => null
            ]
        ];
        
        // Define a empresa atual
        $_SESSION['current_company'] = $_SESSION['companies'][0];
        
        echo json_encode([
            'success' => true,
            'message' => 'Login realizado com sucesso',
            'redirect' => url('dashboard')
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Email ou senha inválidos'
        ]);
    }
}

/**
 * Processa o logout do usuário
 */
function handleLogout() {
    session_destroy();
    echo json_encode([
        'success' => true,
        'message' => 'Logout realizado com sucesso',
        'redirect' => url('login')
    ]);
}

/**
 * Lista os lançamentos financeiros
 */
function handleListarLancamentos() {
    // Parâmetros de filtro
    $data_inicio = sanitizeInput($_POST['data_inicio'] ?? '');
    $data_fim = sanitizeInput($_POST['data_fim'] ?? '');
    $tipo = sanitizeInput($_POST['tipo'] ?? '');
    $categoria = sanitizeInput($_POST['categoria'] ?? '');
    $busca = sanitizeInput($_POST['busca'] ?? '');
    $pagina = intval($_POST['pagina'] ?? 1);
    $por_pagina = 10;
    
    // Simulação de dados para desenvolvimento
    $lancamentos = [];
    
    // Gera 30 lançamentos de exemplo
    for ($i = 1; $i <= 30; $i++) {
        $tipo_lancamento = ($i % 2 == 0) ? 'receita' : 'despesa';
        $categorias_receita = ['Vendas', 'Serviços', 'Investimentos', 'Outros'];
        $categorias_despesa = ['Fornecedores', 'Salários', 'Aluguel', 'Impostos', 'Outros'];
        
        $lancamentos[] = [
            'id' => $i,
            'data' => date('Y-m-d', strtotime("-{$i} days")),
            'descricao' => ($tipo_lancamento == 'receita' ? 'Receita' : 'Despesa') . ' #' . $i,
            'tipo' => $tipo_lancamento,
            'categoria' => $tipo_lancamento == 'receita' 
                ? $categorias_receita[array_rand($categorias_receita)] 
                : $categorias_despesa[array_rand($categorias_despesa)],
            'valor' => $tipo_lancamento == 'receita' 
                ? rand(10000, 50000) / 100 
                : rand(5000, 30000) / 100,
            'conta' => 'Conta Principal',
            'observacao' => 'Observação do lançamento #' . $i
        ];
    }
    
    // Aplica filtros
    if (!empty($data_inicio)) {
        $lancamentos = array_filter($lancamentos, function($item) use ($data_inicio) {
            return $item['data'] >= $data_inicio;
        });
    }
    
    if (!empty($data_fim)) {
        $lancamentos = array_filter($lancamentos, function($item) use ($data_fim) {
            return $item['data'] <= $data_fim;
        });
    }
    
    if (!empty($tipo)) {
        $lancamentos = array_filter($lancamentos, function($item) use ($tipo) {
            return $item['tipo'] == $tipo;
        });
    }
    
    if (!empty($categoria)) {
        $lancamentos = array_filter($lancamentos, function($item) use ($categoria) {
            return $item['categoria'] == $categoria;
        });
    }
    
    if (!empty($busca)) {
        $lancamentos = array_filter($lancamentos, function($item) use ($busca) {
            return stripos($item['descricao'], $busca) !== false || 
                   stripos($item['categoria'], $busca) !== false ||
                   stripos($item['observacao'], $busca) !== false;
        });
    }
    
    // Reindexar o array após os filtros
    $lancamentos = array_values($lancamentos);
    
    // Calcula totais
    $total_receitas = array_reduce($lancamentos, function($carry, $item) {
        return $carry + ($item['tipo'] == 'receita' ? $item['valor'] : 0);
    }, 0);
    
    $total_despesas = array_reduce($lancamentos, function($carry, $item) {
        return $carry + ($item['tipo'] == 'despesa' ? $item['valor'] : 0);
    }, 0);
    
    $saldo = $total_receitas - $total_despesas;
    
    // Paginação
    $total = count($lancamentos);
    $total_paginas = ceil($total / $por_pagina);
    $offset = ($pagina - 1) * $por_pagina;
    $lancamentos_paginados = array_slice($lancamentos, $offset, $por_pagina);
    
    echo json_encode([
        'success' => true,
        'lancamentos' => $lancamentos_paginados,
        'total' => $total,
        'pagina' => $pagina,
        'por_pagina' => $por_pagina,
        'total_paginas' => $total_paginas,
        'resumo' => [
            'receitas' => $total_receitas,
            'despesas' => $total_despesas,
            'saldo' => $saldo
        ]
    ]);
}

/**
 * Adiciona um novo lançamento
 */
function handleAdicionarLancamento() {
    $tipo = sanitizeInput($_POST['tipo'] ?? '');
    $data = sanitizeInput($_POST['data'] ?? '');
    $descricao = sanitizeInput($_POST['descricao'] ?? '');
    $categoria = sanitizeInput($_POST['categoria'] ?? '');
    $valor = floatval(str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor'] ?? 0));
    $conta = sanitizeInput($_POST['conta'] ?? '');
    $observacao = sanitizeInput($_POST['observacao'] ?? '');
    
    // Validação básica
    if (empty($tipo) || empty($data) || empty($descricao) || empty($categoria) || $valor <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Preencha todos os campos obrigatórios'
        ]);
        return;
    }
    
    // Simulação de inserção para desenvolvimento
    echo json_encode([
        'success' => true,
        'message' => 'Lançamento adicionado com sucesso',
        'id' => rand(100, 999)
    ]);
}

/**
 * Edita um lançamento existente
 */
function handleEditarLancamento() {
    $id = intval($_POST['id'] ?? 0);
    $tipo = sanitizeInput($_POST['tipo'] ?? '');
    $data = sanitizeInput($_POST['data'] ?? '');
    $descricao = sanitizeInput($_POST['descricao'] ?? '');
    $categoria = sanitizeInput($_POST['categoria'] ?? '');
    $valor = floatval(str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor'] ?? 0));
    $conta = sanitizeInput($_POST['conta'] ?? '');
    $observacao = sanitizeInput($_POST['observacao'] ?? '');
    
    // Validação básica
    if ($id <= 0 || empty($tipo) || empty($data) || empty($descricao) || empty($categoria) || $valor <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Preencha todos os campos obrigatórios'
        ]);
        return;
    }
    
    // Simulação de atualização para desenvolvimento
    echo json_encode([
        'success' => true,
        'message' => 'Lançamento atualizado com sucesso',
        'id' => $id
    ]);
}

/**
 * Exclui um lançamento
 */
function handleExcluirLancamento() {
    $id = intval($_POST['id'] ?? 0);
    
    // Validação básica
    if ($id <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'ID do lançamento inválido'
        ]);
        return;
    }
    
    // Simulação de exclusão para desenvolvimento
    echo json_encode([
        'success' => true,
        'message' => 'Lançamento excluído com sucesso',
        'id' => $id
    ]);
}

/**
 * Calcula juros simples ou compostos
 */
function handleCalcularJuros() {
    $tipo = sanitizeInput($_POST['tipo'] ?? 'simples');
    $capital = floatval(str_replace(['R$', '.', ','], ['', '', '.'], $_POST['capital'] ?? 0));
    $taxa = floatval(str_replace(',', '.', $_POST['taxa'] ?? 0));
    $periodo = intval($_POST['periodo'] ?? 0);
    $unidade_tempo = sanitizeInput($_POST['unidade_tempo'] ?? 'meses');
    
    // Validação básica
    if ($capital <= 0 || $taxa <= 0 || $periodo <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Preencha todos os campos corretamente'
        ]);
        return;
    }
    
    // Converte a taxa para decimal
    $taxa = $taxa / 100;
    
    // Ajusta a taxa conforme a unidade de tempo
    if ($unidade_tempo == 'anos') {
        $taxa_mensal = $taxa / 12;
        $periodo_meses = $periodo * 12;
    } elseif ($unidade_tempo == 'dias') {
        $taxa_mensal = $taxa * 30;
        $periodo_meses = $periodo / 30;
    } else { // meses
        $taxa_mensal = $taxa;
        $periodo_meses = $periodo;
    }
    
    // Calcula juros e montante
    if ($tipo == 'simples') {
        $juros = calcularJurosSimples($capital, $taxa, $periodo);
        $montante = calcularMontanteJurosSimples($capital, $taxa, $periodo);
    } else {
        $juros = calcularJurosCompostos($capital, $taxa, $periodo);
        $montante = calcularMontanteJurosCompostos($capital, $taxa, $periodo);
    }
    
    // Gera a evolução mês a mês
    $evolucao = [];
    for ($i = 1; $i <= $periodo; $i++) {
        if ($tipo == 'simples') {
            $juros_periodo = calcularJurosSimples($capital, $taxa, $i);
            $montante_periodo = calcularMontanteJurosSimples($capital, $taxa, $i);
        } else {
            $juros_periodo = calcularJurosCompostos($capital, $taxa, $i);
            $montante_periodo = calcularMontanteJurosCompostos($capital, $taxa, $i);
        }
        
        $evolucao[] = [
            'periodo' => $i,
            'juros' => $juros_periodo,
            'montante' => $montante_periodo
        ];
    }
    
    echo json_encode([
        'success' => true,
        'resultado' => [
            'capital' => $capital,
            'taxa' => $taxa * 100,
            'periodo' => $periodo,
            'unidade_tempo' => $unidade_tempo,
            'juros' => $juros,
            'montante' => $montante,
            'evolucao' => $evolucao
        ]
    ]);
}

/**
 * Lista as empresas do usuário
 */
function handleListarEmpresas() {
    // Simulação para desenvolvimento
    echo json_encode([
        'success' => true,
        'empresas' => $_SESSION['companies'] ?? [],
        'empresa_atual' => $_SESSION['current_company'] ?? null
    ]);
}

/**
 * Muda a empresa atual do usuário
 */
function handleMudarEmpresa() {
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    
    // Validação básica
    if ($empresa_id <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'ID da empresa inválido'
        ]);
        return;
    }
    
    // Busca a empresa pelo ID
    $empresa = null;
    foreach ($_SESSION['companies'] as $company) {
        if ($company['id'] == $empresa_id) {
            $empresa = $company;
            break;
        }
    }
    
    if (!$empresa) {
        echo json_encode([
            'success' => false,
            'message' => 'Empresa não encontrada'
        ]);
        return;
    }
    
    // Atualiza a empresa atual
    $_SESSION['current_company'] = $empresa;
    
    echo json_encode([
        'success' => true,
        'message' => 'Empresa alterada com sucesso',
        'empresa' => $empresa
    ]);
}
?>