<?php

    /*
        Ponto de Entrada (Front Controller)
        Todas as requisições passam por aqui.
    */

    // 1. DEBUG (Apenas Desenvolvimento)
    // Mostra erros na tela. Para não expor dados sensíveis do servidor para hackers.    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    // 2. INICIALIZAÇÃO
    // Carrega o arquivo que prepara o ambiente (autoload, sessões, configurações, etc).
    require_once "../app/init.php";

    // 3. ROTEAMENTO
    // Instancia a classe App
    // Ao dar "new App()", o construtor dessa classe vai ler a URL
    // e decidir qual Controller chamar.
    $app = new App();

?>