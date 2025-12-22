<?php

    // Garante que as classes de Entidade estejam disponíveis
    require_once '../app/models/Entitys/Product.php';
    require_once '../app/models/Entitys/User.php';

    class Product extends Controller
    {

        // Se algum método padrão for chamado, redireciona para o index
        public function index()
        {

            // Garante que o usuário está logado
            $data['user'] = $this->getLoggedInUser();

        }

        // Método para exibir os detalhes de um curso específico pelo ID
        public function show($id = null)
        {   

            // 1. Validação do ID
            if (!$id || !is_numeric($id)) 
            {
                redirect("home");
                return;
            }

            // 2. Busca de Dados (DAO)
            $productDAO = $this->loadModel("productDAO");
            $course = $productDAO->getProductById((int)$id);

            if ($course) 
            {
                // 3. Preparação da View
                // Se o curso principal foi encontrado, prepara TODOS os dados
                $data['page_title'] = "Curso: " . $course->getProductName();
                $data['course'] = $course;
                $data['user'] = $this->getLoggedInUser();

                // eu busco também 'outros cursos' para exibir como recomendação na mesma página."
                $data['other_courses'] = $productDAO->getOtherProducts((int)$id);
                
                // 4. Renderização
                // Uso um template específico para detalhes, reutilizando o layout                
                $this->view("centro_esportivo/courses/details", $data);

                return;
                
            } 
            else 
            {
                // Se o curso não existe, exibe a página de erro 404
                $data['page_title'] = "Não Encontrado";
                $data['user'] = $this->getLoggedInUser();
                $this->view("centro_esportivo/404", $data);
            }
        }



        // Método para exibir os detalhes de um curso específico pelo nome na URL
        // Pensando em SEO amigável nos buscadores
        public function coursePage($name = '')
        {
            if (empty($name)) 
            {
                redirect("home");
                return;
            }

            $productDAO = $this->loadModel("productDAO");

            // O DAO precisa ter um método que busca WHERE nome_slug = $name
            $course = $productDAO->getCourseByName($name); 

            if ($course) 
            {
                $data['page_title'] = $course->getProductName();
                $data['course'] = $course;
                $data['user'] = $this->getLoggedInUser();
                
                $data['other_courses'] = $productDAO->getOtherProducts($course->getProductId());

                $this->view("centro_esportivo/courses/details", $data);
            } 
            else 
            {
                $data['page_title'] = "Não Encontrado";
                $data['user'] = $this->getLoggedInUser();
                $this->view("centro_esportivo/404", $data);
            }
        }
    }
?>