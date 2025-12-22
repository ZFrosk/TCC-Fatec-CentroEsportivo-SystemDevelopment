<?php
    use App\Models\Entitys\User;

    require_once(__DIR__ . '/../../../models/Entitys/User.php');

    // Garante que $_SESSION['user'] é um array antes de tentar acessar seus índices
    $userData = (isset($_SESSION['user']) && is_array($_SESSION['user'])) ? $_SESSION['user'] : null;
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!--CSS LINK-->
        <link rel="stylesheet" href="<?=ASSETS?>centro_esportivo/css/style.css"/>

        <!--FAVICON-->
        <link rel="icon" type="image/x-icon" href="<?=ASSETS?>centro_esportivo/imgs/logo.png">

        <!--JAVASCRIPT WHATSAPP ICON-->
        <script src="<?=ASSETS?>centro_esportivo/js/whatsappIcon.js" defer></script>

        <!-- JAVASCRIPT SAVE FORMS -->
        <script src="<?=ASSETS?>centro_esportivo/js/saveForms.js" defer></script>
        
        <!-- JAVASCRIPT FORM VALIDATION -->
        <script src="<?=ASSETS?>centro_esportivo/js/formValidation.js" defer></script>

        <!-- JAVASCRIPT LOCAL DE INICIALIZAÇÃO DO MAPA -->
        <script src="<?= ASSETS ?>centro_esportivo/js/mapGoogleApi.js"></script>

        <!-- JAVASCRIPT SCROLL PROGRESS -->
        <script src="<?=ASSETS?>centro_esportivo/js/scrollProgress.js" defer></script>

        <!-- GOOGLE MAPS API COM CALLBACK PARA initMap -->
        <script
        async
        defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBawBTyuD-NFt6lyS_yaf3Jc-GyHlP8oBw&callback=initMap">
        </script>

        <!--FONTAWESOME LINK-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        
        <!--REMIXICONS-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css" crossorigin="">

        <!--FONTAWESOME LINK-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

        <title><?=$data['page_title'] . " | " . WEBSITE_TITLE?></title>
    </head>

    <body>

        <!-- WHATSAPP BUTTON FLOAT -->
        <a href="https://wa.me/5514998898859?text=Olá%2C%20gostaria%20de%20mais%20informações!" target="_blank" class="whatsapp-button">
            <img src="<?=ASSETS?>centro_esportivo/imgs/whatsapp_icon.svg" alt="WhatsApp">
        </a>

        <!-- VLIBRAS PLUGIN DE ACESSIBILIDADE -->
        <div vw class="enabled">
            <div vw-access-button class="active"></div>
            <div vw-plugin-wrapper>
            <div class="vw-plugin-top-wrapper"></div>
            </div>
        </div>
        <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
        <script>
            new window.VLibras.Widget('https://vlibras.gov.br/app');
        </script>

        <!-- NAVBAR -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-4 fixed-top">
            <div class="container">
                <a href="<?=ROOT?>home">
                    <img id="logoNavbar" src="<?=ASSETS?>centro_esportivo/imgs/logoCentroEsportivo.png">
                </a>

                <?php if (isset($data['user'])): ?>
                    <span style="color: white;">Olá, <?= htmlspecialchars($data['user']->getUsername()); ?></span>
                <?php else: ?>
                    <span style="color: white;">Olá, visitante</span>
                <?php endif; ?>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse nav-buttons" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        
                        <li class="nav-item">
                            <a class="nav-link" href="<?=ROOT?>home#h2Cursos">Modalidades</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?=ROOT?>home#h3Professores">Professores</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?=ROOT?>home#h2Noticias">Notícias</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?=ROOT?>contact">Contato</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?=ROOT?>about">Sobre Nós</a>
                        </li>

                        <?php if (!isset($data['user'])): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?=ROOT?>user/login">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?=ROOT?>user/signup">Signup</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?=ROOT?>user/logout">Logout</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?=ROOT?>shoppingCart">
                                    <i class="fa-solid fa-cart-shopping">
                                        </i>
                                </a>
                                <a href="<?=ROOT?>account"><i class="fa-solid fa-user"></i></a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>