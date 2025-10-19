<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Dashboard</h1>
        <div>
            <button class="btn btn-primary">
                <i class="fas fa-sync-alt me-2"></i> Atualizar
            </button>
        </div>
    </div>

    <!-- Resumo financeiro -->
    <div class="row">
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Saldo Atual</h6>
                            <h3 class="mb-0 text-success">R$ 12.450,75</h3>
                        </div>
                        <div class="icon-box bg-success-light">
                            <i class="fas fa-wallet text-success"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-success">+5.2%</span>
                        <small class="text-muted ms-2">desde o mês passado</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Receitas (mês)</h6>
                            <h3 class="mb-0 text-primary">R$ 8.320,00</h3>
                        </div>
                        <div class="icon-box bg-primary-light">
                            <i class="fas fa-arrow-down text-primary"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-primary">+12.3%</span>
                        <small class="text-muted ms-2">desde o mês passado</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Despesas (mês)</h6>
                            <h3 class="mb-0 text-danger">R$ 5.840,25</h3>
                        </div>
                        <div class="icon-box bg-danger-light">
                            <i class="fas fa-arrow-up text-danger"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-danger">+3.7%</span>
                        <small class="text-muted ms-2">desde o mês passado</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Juros Acumulados</h6>
                            <h3 class="mb-0 text-warning">R$ 1.250,30</h3>
                        </div>
                        <div class="icon-box bg-warning-light">
                            <i class="fas fa-percentage text-warning"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-warning">+2.1%</span>
                        <small class="text-muted ms-2">desde o mês passado</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Gráfico de receitas e despesas -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Receitas vs Despesas</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="chartPeriodDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Últimos 6 meses
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="chartPeriodDropdown">
                            <li><a class="dropdown-item" href="#">Últimos 3 meses</a></li>
                            <li><a class="dropdown-item" href="#">Últimos 6 meses</a></li>
                            <li><a class="dropdown-item" href="#">Este ano</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="revenueExpenseChart" height="300"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Distribuição de despesas -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Distribuição de Despesas</h5>
                </div>
                <div class="card-body">
                    <canvas id="expenseDistributionChart" height="260"></canvas>
                </div>
                <div class="card-footer bg-white p-3">
                    <div class="row text-center">
                        <div class="col">
                            <div class="d-flex align-items-center justify-content-center mb-1">
                                <span class="dot bg-primary me-2"></span>
                                <span>Operacional</span>
                            </div>
                            <h6 class="mb-0">42%</h6>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center justify-content-center mb-1">
                                <span class="dot bg-success me-2"></span>
                                <span>Pessoal</span>
                            </div>
                            <h6 class="mb-0">28%</h6>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center justify-content-center mb-1">
                                <span class="dot bg-warning me-2"></span>
                                <span>Outros</span>
                            </div>
                            <h6 class="mb-0">30%</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Últimos lançamentos -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Últimos Lançamentos</h5>
                    <a href="<?= BASE_URL ?>/?page=lancamentos" class="btn btn-sm btn-primary">
                        Ver todos
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Descrição</th>
                                    <th>Data</th>
                                    <th>Categoria</th>
                                    <th class="text-end">Valor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Pagamento de Fornecedor</td>
                                    <td>15/06/2023</td>
                                    <td><span class="badge bg-danger">Despesa</span></td>
                                    <td class="text-end text-danger">- R$ 1.250,00</td>
                                </tr>
                                <tr>
                                    <td>Recebimento de Cliente</td>
                                    <td>14/06/2023</td>
                                    <td><span class="badge bg-success">Receita</span></td>
                                    <td class="text-end text-success">+ R$ 3.450,00</td>
                                </tr>
                                <tr>
                                    <td>Aluguel</td>
                                    <td>10/06/2023</td>
                                    <td><span class="badge bg-danger">Despesa</span></td>
                                    <td class="text-end text-danger">- R$ 2.000,00</td>
                                </tr>
                                <tr>
                                    <td>Venda de Serviços</td>
                                    <td>08/06/2023</td>
                                    <td><span class="badge bg-success">Receita</span></td>
                                    <td class="text-end text-success">+ R$ 1.800,00</td>
                                </tr>
                                <tr>
                                    <td>Pagamento de Impostos</td>
                                    <td>05/06/2023</td>
                                    <td><span class="badge bg-danger">Despesa</span></td>
                                    <td class="text-end text-danger">- R$ 950,00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Calculadora de Juros -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Calculadora de Juros</h5>
                </div>
                <div class="card-body">
                    <form id="jurosForm" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="valorPrincipal" class="form-label">Valor Principal</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="text" class="form-control mask-currency" id="valorPrincipal" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="taxaJuros" class="form-label">Taxa de Juros (%)</label>
                            <input type="number" class="form-control" id="taxaJuros" step="0.01" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="periodo" class="form-label">Período (meses)</label>
                            <input type="number" class="form-control" id="periodo" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label d-block">Tipo de Juros</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipoJuros" id="jurosSimples" value="simples" checked>
                                <label class="form-check-label" for="jurosSimples">Simples</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipoJuros" id="jurosCompostos" value="compostos">
                                <label class="form-check-label" for="jurosCompostos">Compostos</label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Calcular</button>
                    </form>
                    
                    <div class="result-box mt-4 p-3 border rounded d-none" id="resultadoJuros">
                        <h6 class="mb-3">Resultado:</h6>
                        <div class="row">
                            <div class="col-6">
                                <p class="mb-1">Juros:</p>
                                <h5 id="valorJuros" class="text-primary">R$ 0,00</h5>
                            </div>
                            <div class="col-6">
                                <p class="mb-1">Montante:</p>
                                <h5 id="valorMontante" class="text-success">R$ 0,00</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializa os gráficos
    initCharts();
    
    // Configura o formulário de cálculo de juros
    setupJurosForm();
});

function initCharts() {
    // Gráfico de Receitas vs Despesas
    const revenueExpenseCtx = document.getElementById('revenueExpenseChart').getContext('2d');
    const revenueExpenseChart = new Chart(revenueExpenseCtx, {
        type: 'bar',
        data: {
            labels: ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho'],
            datasets: [
                {
                    label: 'Receitas',
                    data: [7500, 8200, 7800, 9100, 8600, 8320],
                    backgroundColor: '#4361ee',
                    borderColor: '#4361ee',
                    borderWidth: 1
                },
                {
                    label: 'Despesas',
                    data: [5200, 5800, 5500, 6100, 5700, 5840],
                    backgroundColor: '#e63946',
                    borderColor: '#e63946',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'R$ ' + value.toLocaleString('pt-BR');
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                }
            }
        }
    });
    
    // Gráfico de Distribuição de Despesas
    const expenseDistributionCtx = document.getElementById('expenseDistributionChart').getContext('2d');
    const expenseDistributionChart = new Chart(expenseDistributionCtx, {
        type: 'doughnut',
        data: {
            labels: ['Operacional', 'Pessoal', 'Outros'],
            datasets: [{
                data: [42, 28, 30],
                backgroundColor: ['#4361ee', '#4cc9f0', '#f72585'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            },
            cutout: '70%'
        }
    });
}

function setupJurosForm() {
    const form = document.getElementById('jurosForm');
    const resultadoJuros = document.getElementById('resultadoJuros');
    const valorJuros = document.getElementById('valorJuros');
    const valorMontante = document.getElementById('valorMontante');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }
        
        // Obtém os valores do formulário
        let principal = document.getElementById('valorPrincipal').value;
        principal = parseFloat(principal.replace(/[^\d,]/g, '').replace(',', '.'));
        
        const taxa = parseFloat(document.getElementById('taxaJuros').value);
        const periodo = parseInt(document.getElementById('periodo').value);
        const tipoJuros = document.querySelector('input[name="tipoJuros"]:checked').value;
        
        // Calcula os juros
        let juros, montante;
        
        if (tipoJuros === 'simples') {
            juros = principal * (taxa / 100) * periodo;
            montante = principal + juros;
        } else {
            montante = principal * Math.pow(1 + (taxa / 100), periodo);
            juros = montante - principal;
        }
        
        // Exibe o resultado
        valorJuros.textContent = formatMoney(juros);
        valorMontante.textContent = formatMoney(montante);
        resultadoJuros.classList.remove('d-none');
    });
}

function formatMoney(value) {
    return 'R$ ' + value.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}
</script>

<style>
.icon-box {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-box i {
    font-size: 24px;
}

.bg-primary-light {
    background-color: rgba(67, 97, 238, 0.1);
}

.bg-success-light {
    background-color: rgba(76, 201, 240, 0.1);
}

.bg-danger-light {
    background-color: rgba(230, 57, 70, 0.1);
}

.bg-warning-light {
    background-color: rgba(247, 37, 133, 0.1);
}

.dot {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.result-box {
    background-color: rgba(67, 97, 238, 0.05);
}
</style>