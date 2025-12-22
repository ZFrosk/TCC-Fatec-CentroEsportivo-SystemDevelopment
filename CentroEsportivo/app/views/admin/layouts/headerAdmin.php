<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS do admin -->
    <link rel="stylesheet" href="<?=ASSETS?>admin/css/admin-style.css"/>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- JAVASCRIPT SAVE FORMS -->
    <script src="<?=ASSETS?>centro_esportivo/js/saveForms.js" defer></script>
        
    <!-- JAVASCRIPT FORM VALIDATION -->
    <script src="<?=ASSETS?>centro_esportivo/js/formValidation.js" defer></script>

    <!-- JAVASCRIPT SCROLL PROGRESS -->
    <script src="<?=ASSETS?>centro_esportivo/js/scrollProgress.js" defer></script>

    <!-- ApexCharts Gráfico -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="<?=ASSETS?>centro_esportivo/js/pizzaGraficApexCharts.js" defer></script>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- RemixIcons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?=ASSETS?>admin/imgs/gear.png">

    <title><?= $data['page_title'] . " | Administração" ?></title>
</head>
<body>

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

    <!-- Navbar Admin -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
        <div class="container">
            <a href="<?=ROOT?>adminDashboard" class="navbar-brand">
                <img src="<?=ASSETS?>admin/imgs/logo2.png" alt="Logo Admin" height="40">
                <span class="ms-2">Painel Administrativo</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarAdmin">
                <ul class="navbar-nav ms-auto">
                    
                    <?php if (isset($data['admin'])): ?>
                        
                        <li class="nav-item">
                            <span class="nav-link text-white">
                                <i class="fas fa-user-shield"></i> <?= htmlspecialchars($data['admin']->getAdminName()) ?>
                            </span>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="<?=ROOT?>adminDashboard">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=ROOT?>adminlogin/logout">Logout</a> </li>

                    <?php else: ?>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="<?=ROOT?>adminlogin">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
