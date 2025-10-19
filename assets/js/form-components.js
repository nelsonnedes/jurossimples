/**
 * Componentes de formulário personalizados
 * Implementa funcionalidades avançadas para elementos de formulário
 */

function initFormComponents() {
    // Inicializa os selects personalizados
    initCustomSelects();
    
    // Inicializa os campos de data personalizados
    initCustomDatepickers();
    
    // Inicializa máscaras de entrada
    initInputMasks();
    
    // Inicializa validação de formulários
    initFormValidation();
}

/**
 * Inicializa os selects personalizados com funcionalidades avançadas
 */
function initCustomSelects() {
    const selects = document.querySelectorAll('select.custom-select-js');
    
    selects.forEach(select => {
        // Cria o wrapper se ainda não existir
        let wrapper = select.parentElement;
        if (!wrapper.classList.contains('custom-select-container')) {
            wrapper = document.createElement('div');
            wrapper.className = 'custom-select-container';
            select.parentNode.insertBefore(wrapper, select);
            wrapper.appendChild(select);
        }
        
        // Cria o elemento de exibição personalizado
        const customSelect = document.createElement('div');
        customSelect.className = 'custom-select-display';
        customSelect.innerHTML = `
            <span class="selected-option">${select.options[select.selectedIndex]?.text || 'Selecione...'}</span>
            <i class="fas fa-chevron-down"></i>
        `;
        wrapper.appendChild(customSelect);
        
        // Cria a lista de opções
        const optionsList = document.createElement('div');
        optionsList.className = 'custom-select-options';
        
        // Adiciona as opções à lista
        Array.from(select.options).forEach((option, index) => {
            const optionElement = document.createElement('div');
            optionElement.className = 'custom-select-option';
            optionElement.dataset.value = option.value;
            optionElement.textContent = option.text;
            
            if (index === select.selectedIndex) {
                optionElement.classList.add('selected');
            }
            
            optionElement.addEventListener('click', () => {
                // Atualiza o select original
                select.value = option.value;
                
                // Dispara o evento change
                const event = new Event('change', { bubbles: true });
                select.dispatchEvent(event);
                
                // Atualiza a exibição
                customSelect.querySelector('.selected-option').textContent = option.text;
                
                // Atualiza a opção selecionada na lista
                optionsList.querySelectorAll('.custom-select-option').forEach(opt => {
                    opt.classList.remove('selected');
                });
                optionElement.classList.add('selected');
                
                // Fecha a lista
                optionsList.classList.remove('show');
            });
            
            optionsList.appendChild(optionElement);
        });
        
        wrapper.appendChild(optionsList);
        
        // Adiciona evento de clique para abrir/fechar a lista
        customSelect.addEventListener('click', (e) => {
            e.stopPropagation();
            optionsList.classList.toggle('show');
            customSelect.classList.toggle('open');
        });
        
        // Fecha a lista ao clicar fora
        document.addEventListener('click', () => {
            optionsList.classList.remove('show');
            customSelect.classList.remove('open');
        });
        
        // Atualiza a exibição quando o select original muda
        select.addEventListener('change', () => {
            customSelect.querySelector('.selected-option').textContent = 
                select.options[select.selectedIndex]?.text || 'Selecione...';
                
            optionsList.querySelectorAll('.custom-select-option').forEach(opt => {
                if (opt.dataset.value === select.value) {
                    opt.classList.add('selected');
                } else {
                    opt.classList.remove('selected');
                }
            });
        });
    });
}

/**
 * Inicializa os campos de data personalizados
 */
function initCustomDatepickers() {
    const dateInputs = document.querySelectorAll('input[type="date"].custom-datepicker-js');
    
    dateInputs.forEach(input => {
        // Cria um input de texto para exibição formatada
        const displayInput = document.createElement('input');
        displayInput.type = 'text';
        displayInput.className = 'datepicker-display';
        displayInput.placeholder = 'DD/MM/AAAA';
        displayInput.readOnly = true;
        
        // Cria o botão do calendário
        const calendarButton = document.createElement('button');
        calendarButton.type = 'button';
        calendarButton.className = 'datepicker-button';
        calendarButton.innerHTML = '<i class="fas fa-calendar-alt"></i>';
        
        // Cria o wrapper
        const wrapper = document.createElement('div');
        wrapper.className = 'custom-datepicker-container';
        
        // Insere o wrapper antes do input no DOM
        input.parentNode.insertBefore(wrapper, input);
        
        // Esconde o input original e adiciona todos os elementos ao wrapper
        input.style.display = 'none';
        wrapper.appendChild(input);
        wrapper.appendChild(displayInput);
        wrapper.appendChild(calendarButton);
        
        // Atualiza o input de exibição com o valor formatado
        if (input.value) {
            const date = new Date(input.value);
            displayInput.value = formatDate(date);
        }
        
        // Adiciona evento de clique para abrir o calendário nativo
        calendarButton.addEventListener('click', () => {
            input.showPicker();
        });
        
        displayInput.addEventListener('click', () => {
            input.showPicker();
        });
        
        // Atualiza o input de exibição quando o valor do input original muda
        input.addEventListener('change', () => {
            if (input.value) {
                const date = new Date(input.value);
                displayInput.value = formatDate(date);
            } else {
                displayInput.value = '';
            }
        });
    });
}

/**
 * Formata uma data no padrão DD/MM/AAAA
 */
function formatDate(date) {
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    
    return `${day}/${month}/${year}`;
}

/**
 * Inicializa máscaras de entrada para campos específicos
 */
function initInputMasks() {
    // Máscara para CPF
    const cpfInputs = document.querySelectorAll('input.mask-cpf');
    cpfInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            
            if (value.length > 9) {
                value = value.replace(/^(\d{3})(\d{3})(\d{3})(\d{2}).*/, '$1.$2.$3-$4');
            } else if (value.length > 6) {
                value = value.replace(/^(\d{3})(\d{3})(\d{0,3}).*/, '$1.$2.$3');
            } else if (value.length > 3) {
                value = value.replace(/^(\d{3})(\d{0,3}).*/, '$1.$2');
            }
            
            e.target.value = value;
        });
    });
    
    // Máscara para CNPJ
    const cnpjInputs = document.querySelectorAll('input.mask-cnpj');
    cnpjInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 14) value = value.slice(0, 14);
            
            if (value.length > 12) {
                value = value.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2}).*/, '$1.$2.$3/$4-$5');
            } else if (value.length > 8) {
                value = value.replace(/^(\d{2})(\d{3})(\d{3})(\d{0,4}).*/, '$1.$2.$3/$4');
            } else if (value.length > 5) {
                value = value.replace(/^(\d{2})(\d{3})(\d{0,3}).*/, '$1.$2.$3');
            } else if (value.length > 2) {
                value = value.replace(/^(\d{2})(\d{0,3}).*/, '$1.$2');
            }
            
            e.target.value = value;
        });
    });
    
    // Máscara para telefone
    const phoneInputs = document.querySelectorAll('input.mask-phone');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            
            if (value.length > 10) {
                value = value.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
            } else if (value.length > 6) {
                value = value.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
            } else if (value.length > 2) {
                value = value.replace(/^(\d{2})(\d{0,5}).*/, '($1) $2');
            }
            
            e.target.value = value;
        });
    });
    
    // Máscara para moeda
    const currencyInputs = document.querySelectorAll('input.mask-currency');
    currencyInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = (parseInt(value) / 100).toFixed(2) + '';
            value = value.replace(".", ",");
            value = value.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
            e.target.value = 'R$ ' + value;
        });
        
        // Inicializa com valor zero se estiver vazio
        if (!input.value) {
            input.value = 'R$ 0,00';
        }
    });
}

/**
 * Inicializa validação de formulários
 */
function initFormValidation() {
    const forms = document.querySelectorAll('form.needs-validation');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            form.classList.add('was-validated');
            
            // Verifica campos personalizados
            validateCustomFields(form);
        }, false);
    });
}

/**
 * Valida campos personalizados
 */
function validateCustomFields(form) {
    // Valida CPF
    const cpfInputs = form.querySelectorAll('input.validate-cpf');
    cpfInputs.forEach(input => {
        const value = input.value.replace(/\D/g, '');
        const isValid = validateCPF(value);
        
        if (!isValid) {
            input.setCustomValidity('CPF inválido');
        } else {
            input.setCustomValidity('');
        }
    });
    
    // Valida CNPJ
    const cnpjInputs = form.querySelectorAll('input.validate-cnpj');
    cnpjInputs.forEach(input => {
        const value = input.value.replace(/\D/g, '');
        const isValid = validateCNPJ(value);
        
        if (!isValid) {
            input.setCustomValidity('CNPJ inválido');
        } else {
            input.setCustomValidity('');
        }
    });
}

/**
 * Valida um CPF
 */
function validateCPF(cpf) {
    if (cpf.length !== 11) return false;
    
    // Verifica se todos os dígitos são iguais
    if (/^(\d)\1+$/.test(cpf)) return false;
    
    // Calcula o primeiro dígito verificador
    let sum = 0;
    for (let i = 0; i < 9; i++) {
        sum += parseInt(cpf.charAt(i)) * (10 - i);
    }
    let remainder = 11 - (sum % 11);
    let digit1 = remainder > 9 ? 0 : remainder;
    
    // Calcula o segundo dígito verificador
    sum = 0;
    for (let i = 0; i < 10; i++) {
        sum += parseInt(cpf.charAt(i)) * (11 - i);
    }
    remainder = 11 - (sum % 11);
    let digit2 = remainder > 9 ? 0 : remainder;
    
    // Verifica se os dígitos calculados são iguais aos dígitos informados
    return digit1 === parseInt(cpf.charAt(9)) && digit2 === parseInt(cpf.charAt(10));
}

/**
 * Valida um CNPJ
 */
function validateCNPJ(cnpj) {
    if (cnpj.length !== 14) return false;
    
    // Verifica se todos os dígitos são iguais
    if (/^(\d)\1+$/.test(cnpj)) return false;
    
    // Calcula o primeiro dígito verificador
    let size = cnpj.length - 2;
    let numbers = cnpj.substring(0, size);
    const digits = cnpj.substring(size);
    let sum = 0;
    let pos = size - 7;
    
    for (let i = size; i >= 1; i--) {
        sum += numbers.charAt(size - i) * pos--;
        if (pos < 2) pos = 9;
    }
    
    let result = sum % 11 < 2 ? 0 : 11 - sum % 11;
    if (result !== parseInt(digits.charAt(0))) return false;
    
    // Calcula o segundo dígito verificador
    size = size + 1;
    numbers = cnpj.substring(0, size);
    sum = 0;
    pos = size - 7;
    
    for (let i = size; i >= 1; i--) {
        sum += numbers.charAt(size - i) * pos--;
        if (pos < 2) pos = 9;
    }
    
    result = sum % 11 < 2 ? 0 : 11 - sum % 11;
    
    return result === parseInt(digits.charAt(1));
}