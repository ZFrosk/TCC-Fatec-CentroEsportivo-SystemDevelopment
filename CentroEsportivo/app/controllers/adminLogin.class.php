<?php

    class AdminLogin extends Controller
    {
        // Tela de Login do Administrador
        public function index()
        {
            // Usamos a nova chave de sessão que definimos
            if (isset($_SESSION['admin_id'])) {
                header("Location: " . ROOT . "admindashboard");
                exit();
            }

            // Prepara dados para a view de login.
            // Padrão 'Flash Message', mostra o erro uma vez e apaga da sessão, para não ficar aparecendo se o usuário der F5.
            $data['page_title'] = "Login Administrativo";
            $data['error'] = $_SESSION['flash_error'] ?? '';
            unset($_SESSION['flash_error']); // Limpa a mensagem após exibir

            $this->view("admin/loginAdmin", $data);
        }



        // Processa o Login do Administrador
        public function login() 
        {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $email = $_POST['email'] ?? '';
                $password = $_POST['password'] ?? '';

                // Guarda os dados para devolver à view em caso de erro
                $data['email'] = $email;

                $adminDAO = $this->loadModel("AdminDAO");
                
                // CHAMA O MÉTODO DO DAO
                $admin = $adminDAO->findByCredentials($email, $password);

                // CONTROLLER GERENCIA A SESSÃO
                if ($admin) 
                {
                    // Sucesso. Armazenamos apenas o ID na sessão.
                    $_SESSION['admin_id'] = $admin->getAdminId();
                    header("Location: " . ROOT . "admindashboard");
                    exit();
                } 
                else
                {
                    // Falha. O controller define a mensagem de erro.
                    $_SESSION['flash_error'] = "Email ou senha inválidos.";
                    header("Location: " . ROOT . "adminlogin");
                    exit();
                }
            }
        }


        
        // Logout do Administrador
        public function logout()
        {
            if (session_status() == PHP_SESSION_NONE) 
            {
                session_start();
            }
            unset($_SESSION['admin_id']);
            session_destroy();

            header("Location: " . ROOT . "adminlogin");
            exit();
        }
    }
?>