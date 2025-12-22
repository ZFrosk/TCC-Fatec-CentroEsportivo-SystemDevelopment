<?php

    // Nome do site
    define('WEBSITE_TITLE', "Centro Esportivo");

    // Configuração do banco de dados
    define('DB_TYPE','mysql');
    define('DB_NAME','centro_esportivo');
    define('DB_USER','root');
    define('DB_PASS','');
    define('DB_HOST','localhost');

    // Protocolo
    define('PROTOCAL','http');

    // Nome da pasta principal do projeto
    $folder = "CentroEsportivo";

    // Define a URL raiz do projeto
    define('ROOT', PROTOCAL . "://" . $_SERVER['SERVER_NAME'] . "/$folder/public/");

    // Define caminho para assets (imagens, CSS etc.)
    define('ASSETS', PROTOCAL . "://" . $_SERVER['SERVER_NAME'] . "/$folder/public/assets/");

    // Habilita ou desabilita erros do PHP
    define('DEBUG', true);

    if (DEBUG) 
    {
        ini_set("display_errors", 1);
    } 
    else 
    {
        ini_set("display_errors", 0);
    }

    
    // --- INTEGRAÇÕES ---

    // 1. Google Login
    define('GOOGLE_CLIENT_ID', 'SEU_CLIENT_ID_AQUI');
    define('GOOGLE_CLIENT_SECRET', 'SEU_CLIENT_SECRET_AQUI');
    define('GOOGLE_REDIRECT_URL', ROOT . 'logingoogle/callback');

    // 2. Mercado Pago (Token recuperado dos seus logs anteriores)
    define('MP_ACCESS_TOKEN', 'APP_USR-6843273781705739-112320-c9a1ebf249a1669feb01ce416a466560-3008632543'); 

    // 3. E-mail (PHPMailer - Gmail)
    define('SMTP_HOST', 'smtp.gmail.com');
    define('SMTP_USER', 'casaletiago@gmail.com'); // Seu e-mail
    define('SMTP_PASS', 'gzomssiphvtvoqtn');      // Sua senha de app (sem espaços)
    define('SMTP_PORT', 587);
    define('SMTP_SECURE', 'tls'); 
    define('EMAIL_FROM', 'casaletiago@gmail.com');
    define('EMAIL_FROM_NAME', 'Centro Esportivo');
?>
