<?php

class AdminSales extends Controller
{
    // Exibe a página do gráfico de vendas por produto
    public function index()
    {   
        // Garante que o usuário está logado como admin
        $this->requireAdminLogin();

        // Define o título da página
        $data['page_title'] = "Cursos mais Vendidos";
        
        // Passa os dados do admin para o header funcionar corretamente
        $data['admin'] = $this->currentAdmin; 
        
        // Renderiza a view do gráfico
        $this->view("admin/sellingProducts", $data);
    }

    
    // Retorna os dados de vendas por produto em formato JSON
    // rota exclusiva para dados. Ela não retorna HTML, retorna JSON. Ela é consumida via AJAX, pelo JavaScript da view.
    public function chartData()
    {
        $this->requireAdminLogin();

        $orderDAO = $this->loadModel("orderDAO");
        
        // Busca os dados agrupados no banco
        $data = $orderDAO->getSalesByProductData();

        // Define o cabeçalho como JSON e imprime os dados
        header('Content-Type: application/json');
        echo json_encode($data);
        exit; // Para a execução aqui para não carregar HTML extra
    }
}