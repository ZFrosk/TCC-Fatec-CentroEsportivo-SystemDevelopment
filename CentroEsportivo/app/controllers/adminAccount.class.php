<?php

    class AdminAccount extends Controller
    {

        // Perfil do Administrador
        public function index()
        {   
            // Garante que o usuário está logado
            $this->requireAdminLogin();

            $data['page_title'] = "Conta do Administrador";
            $data['admin'] = $this->currentAdmin; // Usa o objeto carregado pelo requireAdminLogin

            $this->view("admin/accountAdmin", $data);
        }



        // Troca de Senha do Administrador
        public function updatePassword()
        {   
            // Garante que o usuário está logado
            $this->requireAdminLogin();

            // Apenas processa se for um envio de formulário
            if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            {

                // 1. VERIFICAÇÃO CRIPTOGRÁFICA
                // O password_verify pega a senha digitada e busca o hash no banco.
                $data = [
                    'page_title' => "Conta do Administrador",
                    'admin'      => $this->currentAdmin, 
                    'message'    => null,
                    'error'      => null
                ];

                // Captura os dados do formulário
                $currentPassword = $_POST['current_password'] ?? '';
                $newPassword     = $_POST['new_password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';

                // Validações
                if (!password_verify($currentPassword, $this->currentAdmin->getAdminPassword())) 
                {
                    $data['error'] = "Senha atual incorreta.";
                } 
                elseif (empty($newPassword)) 
                {
                    $data['error'] = "O campo 'Nova Senha' não pode estar vazio.";
                } 
                elseif ($newPassword !== $confirmPassword) 
                {
                    $data['error'] = "A nova senha e a confirmação não coincidem.";
                } 
                else 
                {   
                    // 2. CRIAÇÃO DE NOVO HASH
                    // O Controller faz o hash da nova senha
                    $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                    // chama o método do DAO, passando a senha JÁ HASHEADA
                    $adminDAO = $this->loadModel("adminDAO");
                    $success = $adminDAO->updatePassword($this->currentAdmin->getAdminId(), $newHashedPassword);

                    if ($success) 
                    {
                        $data['message'] = "Senha atualizada com sucesso!";
                    } 
                    else 
                    {
                        $data['error'] = "Erro ao atualizar a senha.";
                    }
                }

                // Renderiza a view novamente com as mensagens de erro/sucesso
                $this->view("admin/accountAdmin", $data);
                return; 
            }

            // Se não for um POST, simplesmente redireciona para a página da conta
            redirect("adminaccount");
        }
    }
?>