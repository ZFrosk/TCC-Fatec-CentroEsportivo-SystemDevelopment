<?php /** @var array $data */ $this->view("centro_esportivo/layouts/header", $data);?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Dados Cadastrais</title>
    <style>
        /* Estilos CSS Embutidos */
        body { 
            font-family: sans-serif; 
            color: #333; 
            font-size: 12pt; 
        }
        
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 2px solid #f4c30e; 
            padding-bottom: 10px; 
        }
        
        h1 { 
            color: #3f4e6d; 
            font-size: 24pt; 
            margin: 0; 
        }
        
        h2 { 
            color: #666; 
            font-size: 16pt; 
            margin-top: 5px; 
        }
        
        .info-box { 
            background-color: #f9f9f9; 
            border: 1px solid #ddd; 
            padding: 20px; 
            border-radius: 5px; 
        }
        
        .row { 
            margin-bottom: 15px; 
            border-bottom: 1px solid #eee; 
            padding-bottom: 5px; 
        }
        
        .label { 
            font-weight: bold; 
            color: #3f4e6d; 
            width: 180px; /* Largura fixa para alinhar os labels */
            display: inline-block; 
        }
        
        .value { 
            color: #000; 
        }
        
        .footer { 
            position: fixed; 
            bottom: 0; 
            width: 100%; 
            text-align: center; 
            font-size: 10px; 
            color: #999; 
            border-top: 1px solid #eee; 
            padding-top: 10px; 
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Centro Esportivo Porto Alvorada</h1>
        <h2>Relatório de Dados Cadastrais</h2>
    </div>

    <div class="info-box">
        <div class="row">
            <span class="label">Nome Completo:</span>
            <span class="value"><?= htmlspecialchars($data['user']->getUsername()) ?></span>
        </div>

        <div class="row">
            <span class="label">E-mail de Cadastro:</span>
            <span class="value"><?= htmlspecialchars($data['user']->getEmail()) ?></span>
        </div>

        <div class="row">
            <span class="label">ID de Registro:</span>
            <span class="value">#<?= htmlspecialchars($data['user']->getUserId()) ?></span>
        </div>

        <div class="row">
            <span class="label">Data de Cadastro:</span>
            <span class="value"><?= date('d/m/Y H:i', strtotime($data['user']->getDate())) ?></span>
        </div>
        
        <?php if($data['user']->getOauthProvider()): ?>
        <div class="row">
            <span class="label">Tipo de Conta:</span>
            <span class="value">Vinculada ao <?= ucfirst($data['user']->getOauthProvider()) ?></span>
        </div>
        <?php endif; ?>
    </div>

    <div class="footer">
        Este documento foi gerado automaticamente pelo sistema do Centro Esportivo.
    </div>
</body>
