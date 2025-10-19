<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="logo-container">
                <img src="<?= asset('img/logo.svg') ?>" alt="<?= APP_NAME ?>" class="auth-logo">
            </div>
            <h1>Bem-vindo</h1>
            <p>Entre com suas credenciais para acessar o sistema</p>
        </div>
        
        <div class="auth-body">
            <form id="login-form" action="<?= url('api/auth/login') ?>" method="post" class="ajax-form">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-icon-wrapper">
                        <input type="email" id="email" name="email" class="form-control" placeholder="Seu email" required>
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="senha" class="form-label">Senha</label>
                    <div class="input-icon-wrapper">
                        <input type="password" id="senha" name="senha" class="form-control" placeholder="Sua senha" required>
                        <i class="fas fa-lock input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="lembrar" name="lembrar">
                    <label class="form-check-label" for="lembrar">Lembrar-me</label>
                    <a href="<?= url('?page=forgot-password') ?>" class="forgot-password">Esqueceu a senha?</a>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-sign-in-alt"></i> Entrar
                    </button>
                </div>
            </form>
        </div>
        
        <div class="auth-footer">
            <p>Não tem uma conta? <a href="<?= url('?page=register') ?>">Registre-se</a></p>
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

.forgot-password {
    float: right;
    font-size: 0.85rem;
    color: var(--primary-color);
}

.form-check {
    display: flex;
    align-items: center;
}

.form-check-input {
    margin-right: 0.5rem;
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
    // Para demonstração, preenche o formulário com credenciais de teste
    document.getElementById('email').value = 'demo@example.com';
    document.getElementById('senha').value = 'demo123';
    
    // Inicializa componentes
    initPageComponents();
});
</script>