<?php

    // Inclui o arquivo da entidade User para que possa criar objetos dela.
    require_once '../app/models/Entitys/User.php';

    class User extends Controller
    {
        // Redireciona para a conta ou para o login
        public function index()
        {
            // Se o usuário já está logado, vai para a conta, senão para o login.
            if (isset($_SESSION['user_id'])) 
            {
                header("Location: " . ROOT . "account");
            } 
            else 
            {
                header("Location: " . ROOT . "user/login");
            }

            exit();
        }



        // Exibe e processa o formulário de login.
        public function login()
        {
            $data['page_title'] = "Login de Usuário";

            if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            {
                $userDAO = $this->loadModel("userDAO");
                
                $username = $_POST['username'] ?? '';
                $password = $_POST['password'] ?? '';

                // Guarda o que foi digitado para devolver à view em caso de erro
                $data['username'] = $username;

                // O método findByCredentials do DAO deve buscar o usuário
                // pelo e-mail/username e usar password_verify($senha, $hash).
                $user = $userDAO->findByCredentials($username, $password);

                if ($user) 
                {   
                    // Sucesso no login, armazena o ID na sessão
                    $_SESSION['user_id'] = $user->getUserId();
                    header("Location: " . ROOT . "home");
                    exit();
                } 
                else 
                {   
                    // Feedback de erro
                    $data['error'] = 'Usuário ou senha incorretos.';
                }
            }

            $this->view("centro_esportivo/login", $data);
        }



        // Exibe e processa o formulário de cadastro.
        public function signup()
        {
            $data['page_title'] = "Cadastro de Usuário";

            if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            {
                // 1. Controller pega e valida os dados
                $username = $_POST['username'];
                $email = $_POST['email'];
                $password = $_POST['password'];
                $password_confirm = $_POST['password_confirm'];

                // Sticky Forms (Devolve os dados em caso de erro)
                // Guarda os dados para devolver à view em caso de erro
                $data['username'] = $username;
                $data['email'] = $email;
                
                if ($password !== $password_confirm) 
                {
                    $data['error'] = "As senhas não coincidem.";
                } 
                else 
                {
                    // 2. Controller prepara o objeto User para o preenchimento
                    $user = new \App\Models\Entitys\User();
                    $user->setUsername($username);
                    $user->setEmail($email);

                    // 3. Controller faz o HASH da senha
                    $user->setPassword(password_hash($password, PASSWORD_DEFAULT));
                    
                    $user->setUrlAddress(get_random_string_max(60));
                    $user->setDate(date("Y-m-d H:i:s"));

                    // 4. Persistência
                    $userDAO = $this->loadModel("userDAO");

                    if ($userDAO->create($user)) 
                    {
                        header("Location: " . ROOT . "user/login?signup=success");
                        exit();
                    } 
                    else 
                    {
                        // Feedback de erro de usuário existente
                        $data['error'] = 'Este nome de usuário ou e-mail já está em uso.';
                    }
                }
            }

            $this->view("centro_esportivo/signup", $data);
        }

        // Logout do Usuário
        public function logout()
        {
            if (session_status() == PHP_SESSION_NONE) 
            {
                session_start();
            }
            
            unset($_SESSION['user_id']);
            session_destroy();

            header("Location: " . ROOT . "user/login");
            exit();
        }
    }
?>