<?php

    class Order extends Controller
    {
        // Listagem dos pedidos do usuário logado
        public function index()
        {   
            // Garante que o usuário está logado
            $this->requireUserLogin();

            $orderDAO = $this->loadModel("orderDAO");

            // Busca apenas os pedidos DO USUÁRIO LOGADO
            $data['orders'] = $orderDAO->getOrdersByUserId($this->currentUser->getUserId());
            $data['page_title'] = "Meus Pedidos";

            // A linha abaixo busca o usuário que já foi carregado.
            $data['user'] = $this->currentUser;

            $this->view("centro_esportivo/order_index", $data);
        }



        // Detalhes de um pedido específico
        public function details($order_id = null)
        {
            $this->requireUserLogin();
            
            if ($order_id === null && isset($_POST['order_id'])) 
            {
                $order_id = $_POST['order_id'];
            }

            if ($order_id) 
            {
                $orderDAO = $this->loadModel("orderDAO");
                $order = $orderDAO->findById($order_id); 


                // 1. Verifica se o pedido foi encontrado no banco
                // 2. Verifica se o dono do pedido é o mesmo da Sessão Atual
                if ($order && $order->getUser()->getUserId() === $this->currentUser->getUserId()) 
                {
                    // Se passou, carrega os itens do pedido
                    $orderItemsDAO = $this->loadModel("orderItemsDAO");
                    $items = $orderItemsDAO->getItemsByOrderId($order_id);

                    $data['page_title'] = "Detalhes do Pedido";
                    $data['order'] = $order;
                    $data['items'] = $items;
                    $this->view("centro_esportivo/order_details", $data);
                    return;
                }
            }
            
            // Se não houver ID, ou o pedido não for do usuário, redireciona.
            redirect("order");
        }
    }
?>