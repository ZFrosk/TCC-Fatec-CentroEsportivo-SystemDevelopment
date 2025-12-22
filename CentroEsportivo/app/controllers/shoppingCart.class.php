<?php

    class ShoppingCart extends Controller
    {
        // Exibe o carrinho de compras
        public function index()
        {
            // Define o título da página
            $data['page_title'] = "Seu Carrinho";

            // Se a sessão existir, usa ela. Se não, inicia array vazio.
            $cartItems = $_SESSION['cart'] ?? [];
            $data['cart'] = $_SESSION['cart'] ?? [];

            // Verificamos se o usuário está logado
            $data['user'] = $this->getLoggedInUser();

            $total = 0;
            foreach ($cartItems as $item) 
            {
                $total += $item['product_price'] * $item['product_quantity'];
            }

            // CÁLCULO DINÂMICO DO TOTAL
            // Calculo o total em tempo real a cada carregamento da página
            // para garantir que o valor exibido seja sempre a soma exata dos itens."
            $data['total'] = $total; 

            // Chamando a view centro_esportivo/shoppingCart.php,
            // Se não estiver logado, $data['user'] não vai existir.
            $this->view("centro_esportivo/shoppingCart", $data);
        }


        // Adiciona um produto ao carrinho
        public function add()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) 
            {
                $product_id = $_POST['product_id'];

                // Cria objeto DAO para acessar produtos
                $productDAO = $this->loadModel("productDAO");

                // Busca produto no banco
                $product = $productDAO->getProductById($product_id);

                if ($product) 
                {
                    // Carrega carrinho atual da sessão
                    $cart = $_SESSION['cart'] ?? [];

                    // Verifica se produto já está no carrinho
                    $found = false;

                    // Lógica de Incremento: Se já existe, apenas aumenta a quantidade
                    foreach ($cart as &$item) 
                    {
                        if ($item['product_id'] == $product->getProductId()) 
                        {
                            $item['product_image'] = $product->getProductImage();
                            $item['product_quantity']++;
                            $found = true;
                            break;
                        }
                    }

                    // Se não existe, adiciona novo array ao carrinho
                    if (!$found) 
                    {
                        // Monta novo item do carrinho
                        $cart[] = [
                            'product_id' => $product->getProductId(),
                            'product_name' => $product->getProductName(),
                            'product_price' => $product->getProductPrice(),
                            'product_quantity' => 1,
                            'product_image' => $product->getProductImage()
                        ];
                    }

                    // Salva carrinho atualizado na sessão
                    $_SESSION['cart'] = $cart;
                }

                redirect("shoppingCart/index");
            }
        }



        // Remove um produto do carrinho
        public function remove()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) 
            {
                $product_id = $_POST['product_id'];
                $cart = $_SESSION['cart'] ?? [];

                foreach ($cart as $index => $item) 
                {
                    if ($item['product_id'] == $product_id) 
                    {
                        unset($cart[$index]);
                        break;
                    }
                }

                // Reorganiza índices do array após unset()
                $_SESSION['cart'] = array_values($cart);
                redirect("shoppingCart/index");
            }
        }


        
        // Edita a quantidade de um produto no carrinho
        public function edit()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'], $_POST['product_quantity'])) 
            {
                $product_id = $_POST['product_id'];
                $quantity = (int)$_POST['product_quantity'];

                $cart = $_SESSION['cart'] ?? [];

                foreach ($cart as &$item) 
                {
                    if ($item['product_id'] == $product_id) 
                    {
                        // Evita quantidade zero ou negativa
                        $item['product_quantity'] = max(1, $quantity);
                        break;
                    }
                }

                $_SESSION['cart'] = $cart;
                redirect("shoppingCart/index");
            }
        }
    }
?>
