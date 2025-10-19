/**
 * Sistema de gerenciamento de ícones
 * Responsável por aplicar ícones corretos em elementos de formulário
 */

function initIcons() {
    // Aplica ícones aos selects
    applySelectIcons();
    
    // Aplica ícones aos campos de data
    applyDateIcons();
    
    // Observa mudanças no DOM para aplicar ícones em elementos dinâmicos
    observeDOMChanges();
}

/**
 * Aplica ícones aos elementos select
 */
function applySelectIcons() {
    const selects = document.querySelectorAll('select');
    
    selects.forEach(select => {
        const wrapper = document.createElement('div');
        wrapper.className = 'custom-select';
        
        // Insere o wrapper antes do select no DOM
        select.parentNode.insertBefore(wrapper, select);
        
        // Move o select para dentro do wrapper
        wrapper.appendChild(select);
    });
}

/**
 * Aplica ícones aos campos de data
 */
function applyDateIcons() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    
    dateInputs.forEach(input => {
        const wrapper = document.createElement('div');
        wrapper.className = 'custom-datepicker';
        
        // Insere o wrapper antes do input no DOM
        input.parentNode.insertBefore(wrapper, input);
        
        // Move o input para dentro do wrapper
        wrapper.appendChild(input);
    });
}

/**
 * Observa mudanças no DOM para aplicar ícones em elementos adicionados dinamicamente
 */
function observeDOMChanges() {
    // Cria um observador de mutações
    const observer = new MutationObserver(mutations => {
        mutations.forEach(mutation => {
            // Verifica se foram adicionados nós
            if (mutation.addedNodes.length) {
                mutation.addedNodes.forEach(node => {
                    // Verifica se o nó é um elemento
                    if (node.nodeType === Node.ELEMENT_NODE) {
                        // Procura por selects dentro do elemento adicionado
                        const selects = node.querySelectorAll('select');
                        if (selects.length) {
                            applySelectIcons();
                        }
                        
                        // Procura por inputs de data dentro do elemento adicionado
                        const dateInputs = node.querySelectorAll('input[type="date"]');
                        if (dateInputs.length) {
                            applyDateIcons();
                        }
                    }
                });
            }
        });
    });
    
    // Configura o observador para monitorar todo o documento
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
}

/**
 * Força a atualização dos ícones em todos os elementos
 */
function forceIconsUpdate() {
    // Remove todos os wrappers existentes
    const selectWrappers = document.querySelectorAll('.custom-select');
    selectWrappers.forEach(wrapper => {
        const select = wrapper.querySelector('select');
        if (select) {
            wrapper.parentNode.insertBefore(select, wrapper);
            wrapper.parentNode.removeChild(wrapper);
        }
    });
    
    const dateWrappers = document.querySelectorAll('.custom-datepicker');
    dateWrappers.forEach(wrapper => {
        const input = wrapper.querySelector('input[type="date"]');
        if (input) {
            wrapper.parentNode.insertBefore(input, wrapper);
            wrapper.parentNode.removeChild(wrapper);
        }
    });
    
    // Aplica os ícones novamente
    applySelectIcons();
    applyDateIcons();
}