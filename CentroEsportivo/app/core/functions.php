<?php

    /*
        Exibe o conteúdo de uma variável de forma legível para depuração. Envolve a saída na tag HTML <pre> para manter a formatação.
    */ 
    function show($stuff)
    {
        echo "<pre>";
        print_r($stuff);
        echo "</pre>";
    }



    /*
        Gera uma string aleatória com um comprimento variável.
        O comprimento final será um número aleatório entre 4 e o máximo especificado.
    */
    function get_random_string_max($length) 
    {

        $array = array(0,1,2,3,4,5,6,7,8,9,'a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z','A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
        $text = "";

        $length = rand(4,$length);

        for($i=0;$i<$length;$i++) 
        {

            $random = rand(0,61);
            
            $text .= $array[$random];

        }

        return $text;
    }



    /*
        Verifica se existe uma mensagem de erro na sessão e a exibe.
        Depois de exibir, a mensagem é removida da sessão para evitar múltiplas exibições.
    */
    function check_message()
    {

        if(isset($_SESSION['error']) && $_SESSION['error'] != "")
        {
            echo $_SESSION['error'];
            unset($_SESSION['error']);
        }
    }



    /*
        Redireciona o usuário para uma URL específica.
        Usa a constante ROOT como base para a URL.
    */
    function redirect($url) 
    {
        header("Location: " . ROOT . "/" . $url);
        exit;
    }

?>