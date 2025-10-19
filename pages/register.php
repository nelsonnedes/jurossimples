<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="logo-container">
                <img src="<?= asset('img/logo.svg') ?>" alt="<?= APP_NAME ?>" class="auth-logo">
            </div>
            <h1>Criar Conta</h1>
            <p>Preencha os dados para criar sua conta</p>
        </div>
        
        <div class="auth-body">
            <form id="register-form" action="<?= url('api/auth/register') ?>" method="post" class="ajax-form">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                
                <div class="form-group">
                    <label for="nome" class="form-label">Nome Completo</label>
                    <div class="input-icon-wrapper">
                        <input type="text" id="nome" name="nome" class="form-control" placeholder="Seu nome completo" required>
                        <i class="fas fa-user input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-icon-wrapper">
                        <input type="email" id="email" name="email" class="form-control" placeholder="Seu email" required>
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="senha" class="form-label">Senha</label>
                            <div class="input-icon-wrapper">
                                <input type="password" id="senha" name="senha" class="form-control" placeholder="Sua senha" required>
                                <i class="fas fa-lock input-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="confirmar_senha" class="form-label">Confirmar Senha</label>
                            <div class="input-icon-wrapper">
                                <input type="password" id="confirmar_senha" name="confirmar_senha" class="form-control" placeholder="Confirme sua senha" required>
                                <i class="fas fa-lock input-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="empresa" class="form-label">Nome da Empresa</label>
                    <div class="input-icon-wrapper">
                        <input type="text" id="empresa" name="empresa" class="form-control" placeholder="Nome da sua empresa">
                        <i class="fas fa-building input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="cnpj" class="form-label">CNPJ</label>
                    <div class="input-icon-wrapper">
                        <input type="text" id="cnpj" name="cnpj" class="form-control cnpj-mask" placeholder="00.000.000/0000-00">
                        <i class="fas fa-id-card input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="termos" name="termos" required>
                    <label class="form-check-label" for="termos">
                        Concordo com os <a href="#" data-toggle="modal" data-target="#termosModal">Termos de Uso</a> e <a href="#" data-toggle="modal" data-target="#privacidadeModal">Política de Privacidade</a>
                    </label>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-user-plus"></i> Criar Conta
                    </button>
                </div>
            </form>
        </div>
        
        <div class="auth-footer">
            <p>Já tem uma conta? <a href="<?= url('?page=login') ?>">Faça login</a></p>
        </div>
    </div>
    
    <div class="auth-info">
        <div class="auth-info-content">
            <h2><?= APP_NAME ?></h2>
            <p>Sistema completo para gestão financeira e cálculo de juros</p>
            <ul class="auth-features">
                <li><i class="fas fa-chart-line"></i> Dashboard financeiro</li>
                <li><i class="fas fa-calculator"></i> Calculadora de juros</li>
                <li><i class="fas fa-exchange-alt"></i> Controle de lançamentos</li>
                <li><i class="fas fa-file-invoice-dollar"></i> Relatórios detalhados</li>
                <li><i class="fas fa-building"></i> Gestão multi-empresas</li>
            </ul>
        </div>
        <div class="auth-version">
            <p>Versão <?= APP_VERSION ?></p>
        </div>
    </div>
</div>

<!-- Modal Termos de Uso -->
<div class="modal fade" id="termosModal" tabindex="-1" role="dialog" aria-labelledby="termosModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="termosModalLabel">Termos de Uso</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h4>1. Aceitação dos Termos</h4>
                <p>Ao acessar e usar o sistema <?= APP_NAME ?>, você concorda em cumprir estes Termos de Uso. Se você não concordar com algum dos termos, não poderá acessar o sistema.</p>
                
                <h4>2. Uso do Sistema</h4>
                <p>O sistema <?= APP_NAME ?> é uma ferramenta para gestão financeira e cálculo de juros. Você concorda em usar o sistema apenas para fins legais e de acordo com estes termos.</p>
                
                <h4>3. Contas de Usuário</h4>
                <p>Para usar o sistema, você precisa criar uma conta. Você é responsável por manter a confidencialidade de sua senha e por todas as atividades que ocorrem em sua conta.</p>
                
                <h4>4. Limitação de Responsabilidade</h4>
                <p>O sistema é fornecido "como está" e "conforme disponível". Não garantimos que o sistema será ininterrupto, oportuno, seguro ou livre de erros.</p>
                
                <h4>5. Alterações nos Termos</h4>
                <p>Reservamo-nos o direito de modificar estes termos a qualquer momento. É sua responsabilidade verificar periodicamente se há alterações.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Política de Privacidade -->
<div class="modal fade" id="privacidadeModal" tabindex="-1" role="dialog" aria-labelledby="privacidadeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="privacidadeModalLabel">Política de Privacidade</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h4>1. Coleta de Informações</h4>
                <p>Coletamos informações que você nos fornece diretamente, como nome, email, dados da empresa e informações financeiras inseridas no sistema.</p>
                
                <h4>2. Uso das Informações</h4>
                <p>Usamos suas informações para fornecer, manter e melhorar nossos serviços, e para comunicar-nos com você sobre atualizações e novos recursos.</p>
                
                <h4>3. Compartilhamento de Informações</h4>
                <p>Não compartilhamos suas informações pessoais com terceiros, exceto conforme necessário para fornecer nossos serviços ou quando exigido por lei.</p>
                
                <h4>4. Segurança</h4>
                <p>Implementamos medidas de segurança para proteger suas informações contra acesso não autorizado, alteração, divulgação ou destruição.</p>
                
                <h4>5. Alterações nesta Política</h4>
                <p>Podemos atualizar nossa Política de Privacidade periodicamente. Notificaremos você sobre quaisquer alterações publicando a nova política em nosso site.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<style>
.auth-container {
    display: flex;
    min-height: 100vh;
    background: var(--bg-gradient);
}

.auth-page {
    display: flex;
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    box-shadow: var(--shadow-lg);
    border-radius: var(--border-radius);
    overflow: hidden;
}

.auth-card {
    flex: 1;
    background: var(--bg-color);
    padding: 2rem;
    display: flex;
    flex-direction: column;
}

.auth-info {
    flex: 1;
    background: var(--primary-color);
    color: white;
    padding: 2rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.auth-header {
    text-align: center;
    margin-bottom: 2rem;
}

.auth-logo {
    height: 60px;
    margin-bottom: 1rem;
}

.auth-header h1 {
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
    color: var(--primary-color);
}

.auth-header p {
    color: var(--text-muted);
}

.auth-body {
    flex: 1;
}

.auth-footer {
    text-align: center;
    margin-top: 2rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
}

.auth-footer a {
    color: var(--primary-color);
    font-weight: 500;
}

.auth-info-content h2 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.auth-features {
    list-style: none;
    padding: 0;
    margin: 2rem 0;
}

.auth-features li {
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
}

.auth-features li i {
    margin-right: 0.75rem;
    width: 20px;
}

.input-icon-wrapper {
    position: relative;
}

.input-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
}

@media (max-width: 992px) {
    .auth-page {
        flex-direction: column;
    }
    
    .auth-info {
        display: none;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializa componentes
    initPageComponents();
    
    // Inicializa máscaras
    $('.cnpj-mask').mask('00.000.000/0000-00');
    
    // Validação de senha
    $('#register-form').on('submit', function(e) {
        const senha = $('#senha').val();
        const confirmarSenha = $('#confirmar_senha').val();
        
        if (senha !== confirmarSenha) {
            e.preventDefault();
            showNotification('As senhas não conferem', 'danger');
            return false;
        }
        
        if (senha.length < 6) {
            e.preventDefault();
            showNotification('A senha deve ter pelo menos 6 caracteres', 'danger');
            return false;
        }
        
        return true;
    });
});
</script>