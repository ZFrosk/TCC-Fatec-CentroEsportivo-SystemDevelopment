<?php

    class AdminProduct extends Controller
    {
        // Listagem dos produtos
        public function index()
        {   
            // Garante que o usuário está logado
            $this->requireAdminLogin(); // Apenas admin

            $data['admin'] = $this->currentAdmin; // Usa o objeto carregado pelo requireAdminLogin
            
            $productDAO = $this->loadModel("productDAO");
            $products = $productDAO->listAll();
            
            // Nomeando o título da página 
            $data['page_title'] = "Gerenciar Cursos";

            $data['products'] = $products;
            $this->view("admin/products", $data);
        }



        /**
         * Exibe o formulário para cadastrar novo produto.
         */
        public function create()
        {   
            // Garante que o usuário está logado
            $this->requireAdminLogin();

            $data['admin'] = $this->currentAdmin; // Usa o objeto carregado pelo requireAdminLogin

            $data['page_title'] = "Adicionar Curso";
            $this->view("admin/createProduct", $data);
        }



        /*
            Remove produto pelo ID.
        */
        public function delete($id = null)
        {   
            // Garante que o usuário está logado
            $this->requireAdminLogin();

            if ($id !== null) 
            {
                $productDAO = $this->loadModel("productDAO");
                $productDAO->deleteProduct((int)$id);
            }
            header("Location: " . ROOT . "adminproduct");
            exit();
        }
        


        /*
            Exibe o formulário para editar um produto existente.
        */
        public function edit($id = null)
        {
            $this->requireAdminLogin();
            
            if (!$id || !is_numeric($id)) 
            {
                redirect("adminproduct");
            }

            $productDAO = $this->loadModel("productDAO");
            $product = $productDAO->getProductById((int)$id);

            // Se o produto não for encontrado, redireciona de volta para a lista
            if (!$product) 
            {
                redirect("adminproduct");
            }

            $data['page_title'] = "Editar Curso";
            $data['product'] = $product;
            $this->view("admin/editProduct", $data);
        }



        // Processa o formulário para criar um novo produto.
        public function store()
        {
            $this->requireAdminLogin();

            // Apenas executa se o formulário for enviado (método POST)
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                
                // 1. Coleta os dados do formulário
                $name        = $_POST['name'] ?? '';
                $description = $_POST['description'] ?? '';
                $price       = (float)($_POST['price'] ?? 0.0);
                $category    = $_POST['category'] ?? '';
                $color       = $_POST['color'] ?? '';

                // 2. Processa o upload das imagens
                $img1 = $this->uploadImage($_FILES['image1'], "");
                $img2 = $this->uploadImage($_FILES['image2'], "");
                $img3 = $this->uploadImage($_FILES['image3'], "");
                $img4 = $this->uploadImage($_FILES['image4'], "");

                // 3. Validação dos dados
                if (empty($name) || empty($description) || empty($price) || empty($category) || !$img1) 
                {
                    // Se houver erro, redireciona com uma mensagem
                    redirect("adminproduct/create?error=Preencha todos os campos obrigatórios.");
                    return;
                }

                // 4. Chama o DAO para criar o produto no banco
                $productDAO = $this->loadModel("productDAO");
                
                $success = $productDAO->createProduct(
                    $name,
                    $description,
                    $price,
                    $category,
                    $color,
                    $img1, // Nome do arquivo da imagem 1
                    $img2, // Nome do arquivo da imagem 2
                    $img3, // Nome do arquivo da imagem 3
                    $img4  // Nome do arquivo da imagem 4
                );

                // 5. Redireciona com uma mensagem de sucesso ou falha
                if ($success) 
                {
                    header("Location: " . ROOT . "adminproduct?create_success=Curso criado com sucesso!");
                    exit();
                } 
                else 
                {
                    header("Location: " . ROOT . "adminproduct?create_failed=Erro ao criar o curso.");
                    exit();
                }
            }
            
            // Se alguém tentar acessar a URL /store diretamente, apenas redireciona
            redirect("adminproduct");
        }



        // Processa o formulário para atualizar um curso existente.
        public function update()
        {
            $this->requireAdminLogin();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            {
                // 1. Coleta os dados do formulário de edição
                $id          = (int)($_POST['product_id'] ?? 0);
                $name        = $_POST['title'] ?? ''; 
                $description = $_POST['description'] ?? '';
                $price       = (float)($_POST['price'] ?? 0.0);
                $category    = $_POST['category'] ?? '';
                $color       = $_POST['product_color'] ?? '';
                
                // 2. Cria um objeto Product com os dados atualizados
                $productDAO = $this->loadModel("productDAO");
                $product = $productDAO->getProductById($id); // Pega o produto original para manter as imagens
                
                if(!$product)
                {
                    redirect("adminproduct?edit_failed=Produto não encontrado!");
                    return;
                }

                // Atualiza o objeto com os novos dados
                $product->setProductName($name);
                $product->setProductDescription($description);
                $product->setProductPrice($price);
                $product->setProductCategory($category);
                $product->setProductColor($color);

                // 3. Chama o DAO para atualizar o produto no banco
                $success = $productDAO->updateProduct($product);

                // 4. Redireciona com uma mensagem
                if ($success) 
                {
                    header("Location: " . ROOT . "adminproduct?edit_success=Curso atualizado com sucesso!");
                    exit();
                } 
                else 
                {
                    header("Location: " . ROOT . "adminproduct?edit_failed=Erro ao atualizar o curso.");
                    exit();
                }
            }
            
            redirect("adminproduct");
        }
        

        // Função auxiliar para upload de imagens
        private function uploadImage($file, $destination)
        {
            // Verifica se houve upload e se não houve erro no envio
            if (isset($file) && $file['error'] === UPLOAD_ERR_OK) 
            {
                // Gera nome único na foto
                $filename   = uniqid() . "_" . basename($file['name']);
                $targetPath = __DIR__ . "/../../public/assets/admin/imgs/" . $filename;

                // Move da pasta temporária (/tmp/php...) para a pasta do site
                if (move_uploaded_file($file['tmp_name'], $targetPath)) 
                {
                    return $filename;
                }
            }

            return null;
        }
    }
?>