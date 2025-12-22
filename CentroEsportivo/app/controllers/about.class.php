<?php

    class About extends Controller
    {

        public function index()
        {
            // Cria um array com dados que a view pode usar
            $data['page_title'] = "Sobre o Centro Esportivo";

            // Verificamos se o usuário está logado
            if (isset($_SESSION['user_id'])) 
            {
                // Se estiver, usamos o DAO para buscar o objeto User completo
                $userDAO = $this->loadModel("userDAO");
                // E passa o objeto para a view
                $data['user'] = $userDAO->findById($_SESSION['user_id']);
            }
            
            // Se não estiver logado, $data['user'] não vai existir.
            // Chama a view "centro_esportivo/about-us" e passa $data
            $this->view("centro_esportivo/about-us", $data);
        }

    }

?>
