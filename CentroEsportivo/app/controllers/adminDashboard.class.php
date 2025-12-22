<?php

class AdminDashboard extends Controller
{
    // Perfil do Administrador
    public function index()
    {   
        // Garante que o usuário está logado como admin
        $this->requireAdminLogin();

        $data['page_title'] = "Painel Administrativo";
        
        $data['admin'] = $this->currentAdmin; // Usa o objeto carregado pelo requireAdminLogin

        // O controller verifica se há mensagens na URL...
        if (!empty($_GET['order_updated'])) {
            $data['success_message'] = htmlspecialchars($_GET['order_updated']);
        }
        if (!empty($_GET['order_failed'])) {
            $data['error_message'] = htmlspecialchars($_GET['order_failed']);
        }
        
        // --- Lógica de Pedidos ---
        // Carrega o DAO de pedidos e busca todos os pedidos
        $orderDAO = $this->loadModel("orderDAO");
        $data['orders'] = $orderDAO->getAllOrders();

        $this->view("admin/indexAdmin", $data);
    }
}