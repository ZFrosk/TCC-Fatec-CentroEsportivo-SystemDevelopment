document.addEventListener("DOMContentLoaded", function() {
    
    // 1. Seleciona TODOS os formulários da página
    const forms = document.querySelectorAll('form');

    forms.forEach(form => {
        // 2. Adiciona um "ouvinte" para quando tentar enviar
        form.addEventListener('submit', function(event) {
            let hasError = false;

            // 3. Seleciona apenas os campos que têm o atributo 'required'
            const requiredFields = form.querySelectorAll('[required]');

            requiredFields.forEach(field => {
                // Remove erros antigos antes de verificar
                removeError(field);

                // Verifica se está vazio
                if (!field.value.trim()) {
                    showError(field);
                    hasError = true;
                }
            });

            // 4. Se houver erro, impede o envio do formulário
            if (hasError) {
                event.preventDefault();
            }
        });
    });

    // Função para mostrar o erro
    function showError(field) {
        // Adiciona a borda vermelha
        field.classList.add('input-error');

        // Procura a mensagem de erro próxima ao campo
        // (Tenta achar um elemento .form-error logo após o input)
        const errorMsg = field.parentElement.querySelector('.form-error') || field.nextElementSibling;
        
        if (errorMsg && errorMsg.classList.contains('form-error')) {
            errorMsg.classList.add('visible');
        }
    }

    // Função para limpar o erro quando o usuário digita
    function removeError(field) {
        field.classList.remove('input-error');
        
        const errorMsg = field.parentElement.querySelector('.form-error') || field.nextElementSibling;
        if (errorMsg && errorMsg.classList.contains('form-error')) {
            errorMsg.classList.remove('visible');
        }
    }

    // Adiciona evento para limpar o erro assim que o usuário digita algo
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (input.classList.contains('input-error')) {
                removeError(input);
            }
        });
    });
});