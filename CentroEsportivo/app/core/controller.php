    <?php

        abstract class Controller
        {
            // Propriedades para guardar quem está logado, acessível em qualquer controller filho.
            protected ?\App\Models\Entitys\User $currentUser = null;
            protected ?\App\Models\Entitys\Admin $currentAdmin = null;

            /* Carrega uma view, passando um array de dados.
                Verifica se o arquivo da view existe antes de incluir-lo.
                Se não existir, carrega uma página 404 padrão.
            */
            protected function view($view, $data = [])
            {
                if (file_exists("../app/views/" . $view . ".php")) 
                {
                    include "../app/views/" . $view . ".php";
                } 
                else 
                {
                    include "../app/views/centro_esportivo/404.php";
                }
            }


            
            /*
                Carrega um model (DAO) e retorna uma instância dele 
            */
            protected function loadModel($model)
            {
                $path = "../app/models/DAO/" . $model . ".php";

                if (file_exists($path)) 
                {
                    include_once $path;
                    $fullClass = "App\\Models\\DAO\\" . $model;

                    if (class_exists($fullClass)) 
                    {
                        return new $fullClass();
                    } 
                    else 
                    {
                        die("Classe $fullClass não encontrada.");
                    }
                } 
                else 
                {
                    die("Arquivo $path não encontrado.");
                }
                return false;
            }
            


            /*
                Verifica se um usuário comum está logado.
                Se não estiver, redireciona para a página de login.
                Se estiver, carrega o objeto User completo na propriedade $this->currentUser.
            */
            protected function requireUserLogin(): void
            {
                // Verifica se a sessão do usuário está ativa
                if (!isset($_SESSION['user_id'])) 
                {
                    header("Location: " . ROOT . "user/login");
                    exit();
                }

                // Usa o seu método loadModel para pegar o UserDAO
                $userDAO = $this->loadModel("UserDAO");
                $this->currentUser = $userDAO->findById($_SESSION['user_id']);

                if (!$this->currentUser) 
                {
                    // Limpa uma sessão inválida
                    unset($_SESSION['user_id']);
                    header("Location: " . ROOT . "user/login");
                    exit();
                }
            }



            /*
                Verifica se um administrador está logado.
                Se não estiver, redireciona para a página de login de admin.
                Se estiver, carrega o objeto Admin na propriedade $this->currentAdmin.
            */
            protected function requireAdminLogin(): void
            {
                if (!isset($_SESSION['admin_id'])) {
                    header("Location: " . ROOT . "adminlogin");
                    exit();
                }

                $adminDAO = $this->loadModel("AdminDAO");
                $this->currentAdmin = $adminDAO->findById($_SESSION['admin_id']);

                if (!$this->currentAdmin) {
                    unset($_SESSION['admin_id']);
                    header("Location: " . ROOT . "adminlogin");
                    exit();
                }
            }



            /*
                Método auxiliar para buscar o usuário logado.
                Retorna um objeto User ou null se não estiver logado.
            */
            protected function getLoggedInUser(): ?\App\Models\Entitys\User
            {
                if (isset($_SESSION['user_id'])) {
                    $userDAO = $this->loadModel("UserDAO");
                    return $userDAO->findById($_SESSION['user_id']);
                }
                return null;
            }
        }
    ?>