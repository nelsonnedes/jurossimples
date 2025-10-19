<nav id="sidebar" class="sidebar">
    <div class="sidebar-content">
        <div class="sidebar-header">
            <div class="logo">
                <img src="<?= ASSETS_URL ?>/img/logo.svg" alt="<?= SYSTEM_NAME ?>">
                <span><?= SYSTEM_NAME ?></span>
            </div>
            <button id="sidebar-close" class="sidebar-close d-lg-none">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <ul class="sidebar-menu">
            <li class="sidebar-item <?= $page == 'dashboard' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/?page=dashboard" class="sidebar-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="sidebar-item <?= $page == 'lancamentos' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/?page=lancamentos" class="sidebar-link">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Lançamentos</span>
                </a>
            </li>
            
            <li class="sidebar-item <?= $page == 'cadastros' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/?page=cadastros" class="sidebar-link">
                    <i class="fas fa-address-card"></i>
                    <span>Cadastros</span>
                </a>
            </li>
            
            <li class="sidebar-item <?= $page == 'relatorios' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/?page=relatorios" class="sidebar-link">
                    <i class="fas fa-chart-bar"></i>
                    <span>Relatórios</span>
                </a>
            </li>
            
            <li class="sidebar-item <?= $page == 'empresas' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/?page=empresas" class="sidebar-link">
                    <i class="fas fa-building"></i>
                    <span>Empresas</span>
                </a>
            </li>
            
            <li class="sidebar-item <?= $page == 'configuracoes' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/?page=configuracoes" class="sidebar-link">
                    <i class="fas fa-cog"></i>
                    <span>Configurações</span>
                </a>
            </li>
        </ul>
    </div>
    
    <div class="sidebar-footer">
        <div class="version">
            <small>Versão <?= SYSTEM_VERSION ?></small>
        </div>
        <div class="user-info">
            <div class="user-avatar">
                <?= getUserInitials() ?>
            </div>
            <div class="user-details">
                <span class="user-name"><?= getUserName() ?></span>
                <a href="<?= BASE_URL ?>/actions/logout.php" class="logout-link">
                    <i class="fas fa-sign-out-alt"></i> Sair
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="sidebar-overlay"></div>