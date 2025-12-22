<?php

    use App\Core\Database;

    class ShoppingCartDAO
    {   
        protected Database $db;

        /*
            Cria a instância e inicializa o banco.
        */
        public function __construct()
        {
            $this->db = new Database();
        }


        /*
            Adiciona um produto ao carrinho.
            Se o produto já existir no carrinho, apenas aumenta a quantidade.
        */
        public function addToCart($product)
        {
            if (!isset($_SESSION['cart'])) 
            {
                $_SESSION['cart'] = [];
            }

            $product_id = $product['product_id'];

            if (isset($_SESSION['cart'][$product_id])) 
            {
                $_SESSION['cart'][$product_id]['product_quantity'] += 1;
            } 
            else 
            {
                $_SESSION['cart'][$product_id] = [
                    'product_id' => $product['product_id'],
                    'product_name' => $product['product_name'],
                    'product_price' => $product['product_price'],
                    'product_image' => $product['product_image'],
                    'product_quantity' => 1
                ];
            }
        }



        /*
            Remove um produto específico do carrinho.
        */
        public function removeFromCart($product_id)
        {
            if (isset($_SESSION['cart'][$product_id])) 
            {
                unset($_SESSION['cart'][$product_id]);
            }
        }



        /*
            Atualiza a quantidade de um produto no carrinho.
        */
        public function updateQuantity($product_id, $quantity)
        {
            if (isset($_SESSION['cart'][$product_id])) 
            {
                $_SESSION['cart'][$product_id]['product_quantity'] = (int) $quantity;
            }
        }


        
        /*
            Retorna todos os atuais itens no carrinho.
        */
        public function getCartItems()
        {
            return $_SESSION['cart'] ?? [];
        }



        /*
            Calcula o valor total do carrinho.
            Soma (preço * quantidade) de todos os produtos.
        */
        public function getCartTotal()
        {
            $total = 0;
            if (isset($_SESSION['cart'])) 
            {
                foreach ($_SESSION['cart'] as $item) 
                {
                    $total += $item['product_price'] * $item['product_quantity'];
                }
            }
            return $total;
        }



        /*
            Limpa o carrinho, removendo todos os itens.
        */
        public function clearCart()
        {
            unset($_SESSION['cart']);
        }
    }
?>
