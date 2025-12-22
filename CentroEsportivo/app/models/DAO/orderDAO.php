<?php

    namespace App\Models\DAO;

    // Inclui as entidades necessárias.
    require_once(__DIR__ . '/../Entitys/Order.php');
    require_once(__DIR__ . '/../Entitys/User.php');
    require_once(__DIR__ . '/UserDAO.php');

    use App\Models\Entitys\Order;
    use App\Models\Entitys\User;
    use App\Core\Database;

    class OrderDAO
    { 
        private Database $db;
        private UserDAO $userDAO; // Dependência do UserDAO para buscar usuários

        public function __construct()
        {
            $this->db = new Database();
            $this->userDAO = new UserDAO(); 
        }
        

        /*
            Retorna todos os pedidos de um determinado usuário.
            Retorna um array de objetos Order completos.
         */
        public function getOrdersByUserId(int $userId): array
        { 
            // A query usa JOIN para buscar os dados do usuário na mesma consulta.
            $query = "SELECT o.*, u.username, u.email, u.url_address, u.date as user_date
                    FROM orders AS o
                    JOIN users AS u ON o.user_id = u.user_id
                    WHERE o.user_id = :user_id 
                    ORDER BY o.order_date DESC";

            $params = ['user_id' => $userId];
            $result = $this->db->read($query, $params);

            $orders = [];
            if ($result && is_array($result)) 
            {
                foreach ($result as $row) 
                {
                    // método para criar o objeto completo
                    $orders[] = $this->createOrderFromRow($row);
                }
            }
            return $orders;
        }



        /*
            Retorna todos os pedidos do sistema (para o admin).
        */
        public function getAllOrders(): array
        {
            // JOIN aqui para já trazer os dados do usuário de cada pedido.
            $query = "SELECT o.*, u.username, u.email, u.url_address, u.date as user_date
                    FROM orders AS o
                    JOIN users AS u ON o.user_id = u.user_id
                    ORDER BY o.order_date DESC";
                    
            $result = $this->db->read($query);

            $orders = [];
            if ($result && is_array($result)) 
            {
                foreach ($result as $row) 
                {
                    $orders[] = $this->createOrderFromRow($row);
                }
            }
            return $orders;
        }



        /*
            Recebe uma linha do banco e monta os objetos aninhados.
        */
        private function createOrderFromRow($row): Order
        {
            // 1. Primeiro, criamos o objeto User com os dados que vieram do JOIN.
            // (Reutilizando o método de criação do UserDAO se ele for público, ou criando aqui)
            $user = new User(
                user_id: $row->user_id,
                url_address: $row->url_address,
                username: $row->username,
                email: $row->email,
                password: '', // Não populamos a senha por questões de segurança
                date: $row->user_date
            );

            // 2. Depois, criamos o objeto Order, passando o objeto User já pronto.
            return new Order(
                order_id: $row->order_id,
                order_cost: $row->order_cost,
                order_status: $row->order_status,
                order_date: $row->order_date,
                user: $user // Passa o objeto User aqui
            );
        }



        /*
            Cria um pedido no banco de dados a partir dos dados do carrinho
            e salva também os itens do pedido.
        */
        public function createOrder(array $cart, User $user): ?int
        {
            $total = 0;
            foreach ($cart as $item) 
            {
                $total += $item['product_price'] * $item['product_quantity'];
            }

            $orderData = [
                'order_cost'   => $total,
                'order_status' => 'pendente',
                'user_id'      => $user->getUserId(),
                'order_date'   => date('Y-m-d H:i:s')
            ];

            // INSERE O PEDIDO NA TABELA 'orders'
            $sqlOrder = "INSERT INTO orders (order_cost, order_status, user_id, order_date)
                        VALUES (:order_cost, :order_status, :user_id, :order_date)";
            
            $order_id = $this->db->insert($sqlOrder, $orderData);

            // Se a inserção do pedido principal falhar, para aqui.
            if (!$order_id) 
            {
                return null;
            }

            // INSERE CADA ITEM NA TABELA 'order_items'
            foreach ($cart as $item) 
            {
                $itemData = [
                    'order_id'         => $order_id,
                    'product_id'       => $item['product_id'],
                    'product_name'     => $item['product_name'],
                    'product_image'    => $item['product_image'],
                    'product_price'    => $item['product_price'],
                    'product_quantity' => $item['product_quantity'],
                    'user_id'          => $user->getUserId(),
                    'order_date'       => date('Y-m-d H:i:s')
                ];

                $sqlItem = "INSERT INTO order_items 
                            (order_id, product_id, product_name, product_image, product_price, product_quantity, user_id, order_date)
                            VALUES 
                            (:order_id, :product_id, :product_name, :product_image, :product_price, :product_quantity, :user_id, :order_date)";
                
                $this->db->write($sqlItem, $itemData); // Usamos write() pois não precisamos do ID de cada item
            }
            
            // Se tudo deu certo, retorna o ID do pedido principal
            return $order_id;
        }



        /**
         * Retorna os dados para o gráfico de vendas por curso.
         * Conta a QUANTIDADE TOTAL de itens vendidos de cada produto.
         */
        public function getSalesByProductData(): array
        {
            // AJUSTE AQUI: Mudamos de COUNT(oi.item_id) para SUM(oi.product_quantity)
            // Agora ele soma o valor da coluna 'product_quantity' de todas as vendas.
            $query = "SELECT p.product_name AS curso, SUM(oi.product_quantity) AS valor 
                      FROM order_items AS oi
                      JOIN products AS p ON oi.product_id = p.product_id
                      GROUP BY p.product_name 
                      ORDER BY valor DESC";
    
            $result = $this->db->read($query);
    
            if ($result && is_array($result)) 
            {
                return $result;
            }

            return [];
        }



        /**
         * Busca todos os itens (cursos) comprados por um usuário específico.
         * Útil para gerar relatórios e históricos detalhados.
         */
        public function getPurchasedCourses(int $userId): array
        {
            // Buscamos na tabela order_items e fazemos JOIN com products para pegar a descrição atual
            $query = "SELECT oi.*, p.product_description, o.order_status 
                    FROM order_items AS oi
                    JOIN products AS p ON oi.product_id = p.product_id
                    JOIN orders AS o ON oi.order_id = o.order_id
                    WHERE oi.user_id = :user_id
                    ORDER BY oi.order_date DESC";

            $params = ['user_id' => $userId];
            $result = $this->db->read($query, $params);
            
            return ($result && is_array($result)) ? $result : [];
        }

    }
?>