<?php

class Account extends Controller
{

    // Painel do Cliente 
    public function index()
    {
        // Garante que o usuário está logado como usuário comum
        $this->requireUserLogin();

        // O objeto do usuário já está disponível.
        $data['user'] = $this->currentUser;
        $data['page_title'] = "Minha Conta";

        // Carrega o orderDAO e busca os pedidos.
        $orderDAO = $this->loadModel("orderDAO");
        $data['orders'] = $orderDAO->getOrdersByUserId($this->currentUser->getUserId());

        // Mensagens de sucesso ou erro (flash messages).
        $data['message'] = $_SESSION['message'] ?? null;
        $data['error'] = $_SESSION['error'] ?? null;
        unset($_SESSION['message'], $_SESSION['error']);
        
        // 
        $this->view("centro_esportivo/account", $data);
    }


    // Alteração de Senha
    public function updatePassword()
    {   
        // Garante que o usuário está logado
        $this->requireUserLogin(); 

        if ($_SERVER['REQUEST_METHOD'] === 'POST') 
        {
            $current = trim($_POST['current_password'] ?? '');
            $new = trim($_POST['new_password'] ?? '');
            $confirm = trim($_POST['confirm_password'] ?? '');

            // Validações da senha
            if (!password_verify($current, $this->currentUser->getPassword())) 
            {
                $_SESSION['error'] = "Senha atual incorreta.";
            } 
            elseif (empty($current) || empty($new) || empty($confirm)) 
            {
                $_SESSION['error'] = "Todos os campos são obrigatórios.";
            } 
            elseif ($new !== $confirm) 
            {
                $_SESSION['error'] = "A nova senha e a confirmação não coincidem.";
            } 
            else 
            {                
                // O Controller faz o hash da nova senha
                // É utilizado o Bcrypt do PHP que é um padrão de mercado para segurança criptográfica.
                $newHashedPassword = password_hash($new, PASSWORD_DEFAULT);

                // chama o método do DAO
                $userDAO = $this->loadModel("userDAO");
                $success = $userDAO->updatePassword(
                    $this->currentUser->getUserId(),
                    $newHashedPassword
                );

                if ($success) {
                    $_SESSION['message'] = "Senha alterada com sucesso!";
                } else {
                    $_SESSION['error'] = "Ocorreu um erro ao alterar a senha.";
                }
            }
            
            header("Location: " . ROOT . "account");
            exit;
        }
    }
    
}