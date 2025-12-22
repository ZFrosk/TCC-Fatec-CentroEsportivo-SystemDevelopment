<?php

    /*
        Arquivo de Inicialização Principal
        Carrega dependências e configurações globais.
    */

    // 1. SESSÃO
    // Inicia a sessão no servidor. Fundamental para o Login funcionar
    // e para manter o carrinho de compras ou dados do usuário logado.
    session_start();

    // 2. COMPOSER (Autoload)
    // Carrega automaticamente bibliotecas externas e classes.
    require_once __DIR__ . "/../vendor/autoload.php";

    // 3. NÚCLEO DO SISTEMA (Core)
    // Carrega manualmente arquivos que talvez não sejam classes (como config e functions)
    // ou arquivos base que o Autoload precisa ter garantido antes de rodar.
    require_once __DIR__ . "/core/config.php"; // Senhas do banco e URL padrão
    require_once __DIR__ . "/core/functions.php"; // Funções auxiliares (dd(), helpers)
    require_once __DIR__ . "/core/database.php"; // Conexão Singleton com o BD
    require_once __DIR__ . "/core/controller.php"; // A classe Pai de todos os controllers
    require_once __DIR__ . "/core/app.php"; // O Roteador principal
 
?>