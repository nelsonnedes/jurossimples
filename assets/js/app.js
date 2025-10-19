/**
 * Arquivo JavaScript principal da aplicação
 */

document.addEventListener('DOMContentLoaded', function() {
    // Registra o service worker para PWA
    registerServiceWorker();
    
    // Inicializa os tooltips do Bootstrap
    initTooltips();
    
    // Configura os handlers de formulários AJAX
    setupAjaxForms();
    
    // Configura a navegação SPA (Single Page Application)
    setupSPA();
});

/**
 * Registra o service worker para funcionalidade PWA
 */
function registerServiceWorker() {
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/service-worker.js')
            .then(registration => {
                console.log('Service Worker registrado com sucesso:', registration);
            })
            .catch(error => {
                console.error('Erro ao registrar Service Worker:', error);
            });
    }
}

/**
 * Inicializa os tooltips do Bootstrap
 */
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

/**
 * Configura os formulários para submissão via AJAX
 */
function setupAjaxForms() {
    document.querySelectorAll('form.ajax-form').forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            
            // Verifica se o formulário é válido
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }
            
            // Mostra o indicador de carregamento
            showLoading();
            
            // Coleta os dados do formulário
            const formData = new FormData(form);
            
            // Envia os dados via AJAX
            fetch(form.action, {
                method: form.method || 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                
                if (data.success) {
                    // Exibe mensagem de sucesso
                    showNotification('success', data.message || 'Operação realizada com sucesso!');
                    
                    // Executa callback de sucesso se existir
                    if (form.dataset.successCallback) {
                        window[form.dataset.successCallback](data);
                    }
                    
                    // Redireciona se necessário
                    if (data.redirect) {
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1000);
                    }
                    
                    // Limpa o formulário se necessário
                    if (form.dataset.resetOnSuccess !== 'false') {
                        form.reset();
                        form.classList.remove('was-validated');
                    }
                } else {
                    // Exibe mensagem de erro
                    showNotification('danger', data.message || 'Ocorreu um erro ao processar a solicitação.');
                    
                    // Exibe erros de validação se existirem
                    if (data.errors) {
                        Object.keys(data.errors).forEach(field => {
                            const input = form.querySelector(`[name="${field}"]`);
                            if (input) {
                                input.setCustomValidity(data.errors[field]);
                                input.nextElementSibling.textContent = data.errors[field];
                            }
                        });
                    }
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Erro:', error);
                showNotification('danger', 'Ocorreu um erro ao processar a solicitação. Tente novamente.');
            });
        });
    });
}

/**
 * Configura a navegação SPA (Single Page Application)
 */
function setupSPA() {
    // Intercepta cliques em links internos
    document.addEventListener('click', function(event) {
        // Verifica se o clique foi em um link
        let target = event.target;
        while (target && target.tagName !== 'A') {
            target = target.parentNode;
            if (!target) return;
        }
        
        // Ignora links externos, links com target="_blank" e links de download
        if (!target.href || 
            target.getAttribute('target') === '_blank' || 
            target.getAttribute('download') !== null ||
            target.href.indexOf(window.location.origin) !== 0) {
            return;
        }
        
        // Ignora links para arquivos
        const fileExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.pdf', '.doc', '.xls', '.zip'];
        if (fileExtensions.some(ext => target.href.toLowerCase().endsWith(ext))) {
            return;
        }
        
        // Ignora links com data-spa="false"
        if (target.dataset.spa === 'false') {
            return;
        }
        
        // Previne o comportamento padrão
        event.preventDefault();
        
        // Obtém a URL
        const url = new URL(target.href);
        
        // Carrega a página via AJAX
        loadPage(url.pathname + url.search);
    });
    
    // Configura o evento popstate para navegação pelo histórico
    window.addEventListener('popstate', function(event) {
        if (event.state && event.state.url) {
            loadPage(event.state.url, false);
        }
    });
}

/**
 * Carrega uma página via AJAX
 */
function loadPage(url, addToHistory = true) {
    showLoading();
    
    fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        // Atualiza o conteúdo principal
        const contentContainer = document.getElementById('main-content');
        if (contentContainer) {
            contentContainer.innerHTML = html;
            
            // Executa scripts na resposta
            const scripts = contentContainer.querySelectorAll('script');
            scripts.forEach(script => {
                const newScript = document.createElement('script');
                Array.from(script.attributes).forEach(attr => {
                    newScript.setAttribute(attr.name, attr.value);
                });
                newScript.appendChild(document.createTextNode(script.innerHTML));
                script.parentNode.replaceChild(newScript, script);
            });
            
            // Atualiza o título da página
            const titleMatch = html.match(/<title>(.*?)<\/title>/i);
            if (titleMatch && titleMatch[1]) {
                document.title = titleMatch[1];
            }
            
            // Adiciona a URL ao histórico
            if (addToHistory) {
                history.pushState({ url }, document.title, url);
            }
            
            // Rola para o topo da página
            window.scrollTo(0, 0);
            
            // Inicializa componentes na nova página
            initPageComponents();
        }
        
        hideLoading();
    })
    .catch(error => {
        console.error('Erro ao carregar página:', error);
        hideLoading();
        showNotification('danger', 'Erro ao carregar a página. Tente novamente.');
    });
}

/**
 * Inicializa componentes na página carregada
 */
function initPageComponents() {
    // Inicializa tooltips
    initTooltips();
    
    // Inicializa ícones
    if (typeof initIcons === 'function') {
        initIcons();
    }
    
    // Inicializa componentes de formulário
    if (typeof initFormComponents === 'function') {
        initFormComponents();
    }
    
    // Configura formulários AJAX
    setupAjaxForms();
    
    // Dispara evento de página carregada
    document.dispatchEvent(new CustomEvent('page:loaded'));
}

/**
 * Exibe uma notificação na tela
 */
function showNotification(type, message, duration = 5000) {
    // Cria o elemento de notificação
    const notification = document.createElement('div');
    notification.className = `toast align-items-center text-white bg-${type} border-0`;
    notification.setAttribute('role', 'alert');
    notification.setAttribute('aria-live', 'assertive');
    notification.setAttribute('aria-atomic', 'true');
    
    // Define o conteúdo da notificação
    notification.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fechar"></button>
        </div>
    `;
    
    // Adiciona a notificação ao container
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        document.body.appendChild(container);
    }
    
    container.appendChild(notification);
    
    // Inicializa e exibe a notificação
    const toast = new bootstrap.Toast(notification, {
        autohide: true,
        delay: duration
    });
    
    toast.show();
    
    // Remove a notificação após ser fechada
    notification.addEventListener('hidden.bs.toast', function() {
        notification.remove();
    });
}

/**
 * Funções para exibir/ocultar o modal de carregamento
 */
function showLoading() {
    const loadingModal = document.getElementById('loading-modal');
    if (loadingModal) {
        loadingModal.classList.add('show');
    }
}

function hideLoading() {
    const loadingModal = document.getElementById('loading-modal');
    if (loadingModal) {
        loadingModal.classList.remove('show');
    }
}