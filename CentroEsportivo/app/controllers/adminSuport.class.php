<?php

class AdminSuport extends Controller
{
    // Suporte ao Administrador
    public function index()
    {   
        // Garante que o usuário está logado
        $this->requireAdminLogin();
        
        $data['admin'] = $this->currentAdmin; 
        
        // Nomeando o título da página
        $data['page_title'] = "Ajuda e Suporte";

        // Renderiza a view de suporte
        $this->view("admin/suport", $data);
    }
}
?>