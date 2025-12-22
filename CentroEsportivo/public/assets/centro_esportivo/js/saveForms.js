document.addEventListener("DOMContentLoaded", function() 
{
    // Lista de configurações: ID do campo => Nome da chave no LocalStorage
    const fieldsToSave = {
        // Cadastro de Usuário
        'register-name': 'signup_username',
        'register-email': 'signup_email',
        
        // Login de Usuário
        'login-username': 'login_username', // Lembre de por id="login-username" no input
        
        // Login de Admin
        'admin-email': 'admin_login_email', // Lembre de por id="admin-email" no input

        // Contato (Usuário)
        'contact-name': 'contact_form_name',
        'contact-email': 'contact_form_email',
        'contact-subject': 'contact_form_subject',
        'contact-message': 'contact_form_message',
        
        // Criar Produto (Admin)
        'prod-name': 'new_prod_name',       // id="prod-name"
        'prod-desc': 'new_prod_desc',       // id="prod-desc"
        'prod-price': 'new_prod_price',     // id="prod-price"
        'prod-cat': 'new_prod_cat',         // id="prod-cat"
        'prod-color': 'new_prod_color'      // id="prod-color"

        
    };

    // Carregar dados salvos
    for (const [inputId, storageKey] of Object.entries(fieldsToSave)) 
    {
        const inputElement = document.getElementById(inputId);
        
        // Só executa se o elemento existir na página atual
        if (inputElement) 
        {
            const savedValue = localStorage.getItem(storageKey);
            
            // Preenche se tiver valor salvo e o campo estiver vazio
            if (savedValue && inputElement.value === '') 
            {
                inputElement.value = savedValue;
            }

            // Adicionar ouvinte para salvar enquanto digita
            inputElement.addEventListener('input', function() 
            {
                localStorage.setItem(storageKey, inputElement.value);
            });
        }
    }
});