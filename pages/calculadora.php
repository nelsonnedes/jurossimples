<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Calculadora de Juros</h1>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Calculadora de Juros</h5>
                </div>
                <div class="card-body">
                    <form id="calculadoraForm" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="tipoCalculo" class="form-label">Tipo de Cálculo</label>
                            <select class="form-select" id="tipoCalculo" required>
                                <option value="jurosSimples">Juros Simples</option>
                                <option value="jurosCompostos">Juros Compostos</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="valorPrincipal" class="form-label">Valor Principal (Capital)</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="text" class="form-control mask-currency" id="valorPrincipal" required>
                                <div class="invalid-feedback">
                                    Informe o valor principal.
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="taxaJuros" class="form-label">Taxa de Juros (%)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="taxaJuros" step="0.01" min="0" required>
                                <span class="input-group-text">%</span>
                                <div class="invalid-feedback">
                                    Informe a taxa de juros.
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="periodo" class="form-label">Período</label>
                                <input type="number" class="form-control" id="periodo" min="1" required>
                                <div class="invalid-feedback">
                                    Informe o período.
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="unidadeTempo" class="form-label">Unidade de Tempo</label>
                                <select class="form-select" id="unidadeTempo" required>
                                    <option value="dias">Dias</option>
                                    <option value="meses" selected>Meses</option>
                                    <option value="anos">Anos</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-calculator me-2"></i> Calcular
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="fas fa-eraser me-2"></i> Limpar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Resultado</h5>
                </div>
                <div class="card-body">
                    <div id="resultadoContainer" class="d-none">
                        <div class="alert alert-info mb-4">
                            <h6 class="alert-heading">Dados do Cálculo:</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Tipo:</strong> <span id="resultTipo"></span></p>
                                    <p class="mb-1"><strong>Capital:</strong> <span id="resultCapital"></span></p>
                                    <p class="mb-1"><strong>Taxa:</strong> <span id="resultTaxa"></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Período:</strong> <span id="resultPeriodo"></span></p>
                                    <p class="mb-1"><strong>Data Inicial:</strong> <span id="resultDataInicial"></span></p>
                                    <p class="mb-1"><strong>Data Final:</strong> <span id="resultDataFinal"></span></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="result-box p-3 border rounded text-center">
                                    <h6 class="text-muted mb-2">Capital</h6>
                                    <h4 id="resultadoCapital" class="mb-0">R$ 0,00</h4>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="result-box p-3 border rounded text-center">
                                    <h6 class="text-muted mb-2">Juros</h6>
                                    <h4 id="resultadoJuros" class="mb-0 text-primary">R$ 0,00</h4>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="result-box p-3 border rounded text-center">
                                    <h6 class="text-muted mb-2">Montante</h6>
                                    <h4 id="resultadoMontante" class="mb-0 text-success">R$ 0,00</h4>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Evolução do Montante</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="evolucaoChart" height="200"></canvas>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered" id="tabelaEvolucao">
                                <thead>
                                    <tr>
                                        <th>Período</th>
                                        <th>Data</th>
                                        <th>Juros</th>
                                        <th>Montante</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Será preenchido via JavaScript -->
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" class="btn btn-outline-primary me-2" id="btnImprimir">
                                <i class="fas fa-print me-2"></i> Imprimir
                            </button>
                            <button type="button" class="btn btn-outline-success" id="btnExportar">
                                <i class="fas fa-file-excel me-2"></i> Exportar
                            </button>
                        </div>
                    </div>
                    
                    <div id="semResultado" class="text-center py-5">
                        <i class="fas fa-calculator fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Preencha o formulário e clique em Calcular</h5>
                        <p class="text-muted">Os resultados serão exibidos aqui.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const calculadoraForm = document.getElementById('calculadoraForm');
    const resultadoContainer = document.getElementById('resultadoContainer');
    const semResultado = document.getElementById('semResultado');
    
    // Inicializa os componentes de formulário
    initFormComponents();
    
    // Configura o formulário
    calculadoraForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!calculadoraForm.checkValidity()) {
            e.stopPropagation();
            calculadoraForm.classList.add('was-validated');
            return;
        }
        
        // Calcula os resultados
        calcularResultados();
    });
    
    // Configura o botão de reset
    calculadoraForm.addEventListener('reset', function() {
        calculadoraForm.classList.remove('was-validated');
        semResultado.classList.remove('d-none');
        resultadoContainer.classList.add('d-none');
    });
    
    // Configura os botões de imprimir e exportar
    document.getElementById('btnImprimir').addEventListener('click', function() {
        window.print();
    });
    
    document.getElementById('btnExportar').addEventListener('click', function() {
        exportarParaExcel();
    });
});

function initFormComponents() {
    // Inicializa máscaras de input
    const currencyInputs = document.querySelectorAll('.mask-currency');
    currencyInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value;
            value = value.replace(/\D/g, '');
            value = (parseInt(value) / 100).toFixed(2);
            e.target.value = formatMoney(value);
        });
    });
}

function calcularResultados() {
    // Obtém os valores do formulário
    const tipoCalculo = document.getElementById('tipoCalculo').value;
    let valorPrincipal = document.getElementById('valorPrincipal').value;
    valorPrincipal = parseFloat(valorPrincipal.replace(/[^\d,]/g, '').replace(',', '.'));
    
    const taxaJuros = parseFloat(document.getElementById('taxaJuros').value);
    const periodo = parseInt(document.getElementById('periodo').value);
    const unidadeTempo = document.getElementById('unidadeTempo').value;
    
    // Calcula os resultados
    let resultados = [];
    let montante = 0;
    let juros = 0;
    
    // Data inicial (hoje) e data final
    const dataInicial = new Date();
    let dataFinal = new Date();
    
    // Ajusta a data final com base na unidade de tempo
    if (unidadeTempo === 'dias') {
        dataFinal.setDate(dataFinal.getDate() + periodo);
    } else if (unidadeTempo === 'meses') {
        dataFinal.setMonth(dataFinal.getMonth() + periodo);
    } else if (unidadeTempo === 'anos') {
        dataFinal.setFullYear(dataFinal.getFullYear() + periodo);
    }
    
    // Calcula os resultados para cada período
    for (let i = 1; i <= periodo; i++) {
        let dataAtual = new Date();
        
        if (unidadeTempo === 'dias') {
            dataAtual.setDate(dataAtual.getDate() + i);
        } else if (unidadeTempo === 'meses') {
            dataAtual.setMonth(dataAtual.getMonth() + i);
        } else if (unidadeTempo === 'anos') {
            dataAtual.setFullYear(dataAtual.getFullYear() + i);
        }
        
        if (tipoCalculo === 'jurosSimples') {
            juros = valorPrincipal * (taxaJuros / 100) * i;
            montante = valorPrincipal + juros;
        } else {
            montante = valorPrincipal * Math.pow(1 + (taxaJuros / 100), i);
            juros = montante - valorPrincipal;
        }
        
        resultados.push({
            periodo: i,
            data: dataAtual,
            juros: juros,
            montante: montante
        });
    }
    
    // Exibe os resultados
    exibirResultados(tipoCalculo, valorPrincipal, taxaJuros, periodo, unidadeTempo, dataInicial, dataFinal, resultados);
}

function exibirResultados(tipo, capital, taxa, periodo, unidade, dataInicial, dataFinal, resultados) {
    // Mostra o container de resultados
    document.getElementById('resultadoContainer').classList.remove('d-none');
    document.getElementById('semResultado').classList.add('d-none');
    
    // Preenche os dados do cálculo
    document.getElementById('resultTipo').textContent = tipo === 'jurosSimples' ? 'Juros Simples' : 'Juros Compostos';
    document.getElementById('resultCapital').textContent = formatMoney(capital);
    document.getElementById('resultTaxa').textContent = taxa + '% ao ' + (unidade === 'dias' ? 'dia' : unidade === 'meses' ? 'mês' : 'ano');
    document.getElementById('resultPeriodo').textContent = periodo + ' ' + unidade;
    document.getElementById('resultDataInicial').textContent = formatDate(dataInicial);
    document.getElementById('resultDataFinal').textContent = formatDate(dataFinal);
    
    // Preenche os valores principais
    document.getElementById('resultadoCapital').textContent = formatMoney(capital);
    document.getElementById('resultadoJuros').textContent = formatMoney(resultados[resultados.length - 1].juros);
    document.getElementById('resultadoMontante').textContent = formatMoney(resultados[resultados.length - 1].montante);
    
    // Preenche a tabela de evolução
    const tbody = document.getElementById('tabelaEvolucao').querySelector('tbody');
    tbody.innerHTML = '';
    
    resultados.forEach(resultado => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${resultado.periodo}</td>
            <td>${formatDate(resultado.data)}</td>
            <td>${formatMoney(resultado.juros)}</td>
            <td>${formatMoney(resultado.montante)}</td>
        `;
        tbody.appendChild(tr);
    });
    
    // Cria o gráfico de evolução
    criarGraficoEvolucao(resultados);
}

function criarGraficoEvolucao(resultados) {
    const ctx = document.getElementById('evolucaoChart').getContext('2d');
    
    // Destrói o gráfico anterior se existir
    if (window.evolucaoChart) {
        window.evolucaoChart.destroy();
    }
    
    // Prepara os dados para o gráfico
    const labels = resultados.map(r => r.periodo);
    const montanteData = resultados.map(r => r.montante);
    const jurosData = resultados.map(r => r.juros);
    
    // Cria o novo gráfico
    window.evolucaoChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Montante',
                    data: montanteData,
                    borderColor: '#4cc9f0',
                    backgroundColor: 'rgba(76, 201, 240, 0.1)',
                    borderWidth: 2,
                    fill: true
                },
                {
                    label: 'Juros',
                    data: jurosData,
                    borderColor: '#f72585',
                    backgroundColor: 'rgba(247, 37, 133, 0.1)',
                    borderWidth: 2,
                    fill: true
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
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += formatMoney(context.raw);
                            return label;
                        }
                    }
                }
            }
        }
    });
}

function exportarParaExcel() {
    // Em uma implementação real, isso seria feito com uma biblioteca como SheetJS
    // ou enviando uma requisição para o servidor gerar o arquivo Excel
    alert('Funcionalidade de exportação será implementada no backend.');
}

function formatMoney(value) {
    return 'R$ ' + parseFloat(value).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function formatDate(date) {
    return date.toLocaleDateString('pt-BR');
}
</script>

<style>
.result-box {
    background-color: rgba(67, 97, 238, 0.05);
    transition: all 0.3s ease;
}

.result-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

@media print {
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .btn, .sidebar, .app-header, .app-footer {
        display: none !important;
    }
    
    .container-fluid {
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
}
</style>