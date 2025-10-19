<footer class="app-footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; <?= date('Y') ?> <?= SYSTEM_NAME ?>. Todos os direitos reservados.</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>Versão <?= SYSTEM_VERSION ?></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modal de Carregamento -->
    <div class="loading-modal" id="loading-modal">
        <div class="spinner-border text-light" role="status">
            <span class="visually-hidden">Carregando...</span>
        </div>
        <p>Processando...</p>
    </div>

    <!-- Scripts adicionais -->
    <script src="<?= ASSETS_URL ?>/js/icons.js"></script>
    <script src="<?= ASSETS_URL ?>/js/form-components.js"></script>
    <script>
        // Inicializa os componentes personalizados
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializa os ícones
            initIcons();
            
            // Inicializa os componentes de formulário
            initFormComponents();
            
            // Configura o alternador de tema
            const themeToggle = document.getElementById('theme-toggle-btn');
            if (themeToggle) {
                themeToggle.addEventListener('click', function() {
                    toggleTheme();
                });
            }
            
            // Configura o alternador de sidebar
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebarClose = document.getElementById('sidebar-close');
            const sidebarOverlay = document.querySelector('.sidebar-overlay');
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    document.body.classList.toggle('sidebar-open');
                });
            }
            
            if (sidebarClose) {
                sidebarClose.addEventListener('click', function() {
                    document.body.classList.remove('sidebar-open');
                });
            }
            
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', function() {
                    document.body.classList.remove('sidebar-open');
                });
            }
            
            // Configura o seletor de empresa
            const companySelect = document.getElementById('company-select');
            if (companySelect) {
                companySelect.addEventListener('change', function() {
                    changeCompany(this.value);
                });
            }
        });
        
        // Função para alternar o tema
        function toggleTheme() {
            const currentTheme = document.body.classList.contains('dark-theme') ? 'dark' : 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.body.classList.remove(`${currentTheme}-theme`);
            document.body.classList.add(`${newTheme}-theme`);
            
            const themeIcon = document.querySelector('#theme-toggle-btn i');
            if (themeIcon) {
                themeIcon.classList.remove(newTheme === 'dark' ? 'fa-sun' : 'fa-moon');
                themeIcon.classList.add(newTheme === 'dark' ? 'fa-moon' : 'fa-sun');
            }
            
            // Salva a preferência do usuário
            fetch('<?= BASE_URL ?>/actions/save_theme.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `theme=${newTheme}`
            });
        }
        
        // Função para mudar de empresa
        function changeCompany(companyId) {
            showLoading();
            
            fetch('<?= BASE_URL ?>/actions/change_company.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `company_id=${companyId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    hideLoading();
                    alert('Erro ao mudar de empresa: ' + data.message);
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Erro:', error);
                alert('Erro ao mudar de empresa. Tente novamente.');
            });
        }
        
        // Funções para exibir/ocultar o modal de carregamento
        function showLoading() {
            document.getElementById('loading-modal').classList.add('show');
        }
        
        function hideLoading() {
            document.getElementById('loading-modal').classList.remove('show');
        }
    </script>
</body>
</html>