<?php

    class Home extends Controller
    {
        public function index()
        {
            // Carrega o DAO de produtos
            $productDAO = $this->loadModel("productDAO");
            $data['produtos'] = $productDAO->listAll();
            
            // Nomeando o título da página
            $data['page_title'] = "Home";
            
            // Verificamos se o usuário está logado
            $data['user'] = $this->getLoggedInUser();


            $this->view("centro_esportivo/index", $data);
        }
    }
?>