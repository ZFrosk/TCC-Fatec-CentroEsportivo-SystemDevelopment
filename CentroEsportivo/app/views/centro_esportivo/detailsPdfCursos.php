<?php /** @var array $data */ $this->view("centro_esportivo/layouts/header", $data);?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Meus Cursos Comprados</title>
        <style>
            /* Estilos CSS Embutidos para garantir compatibilidade total com mPDF */
            body { 
                font-family: sans-serif; 
                color: #333; 
                font-size: 11pt; 
            }
            
            .header { 
                text-align: center; 
                margin-bottom: 30px; 
            }
            
            h1 { 
                color: #3f4e6d; 
                font-size: 22pt; 
                margin-bottom: 10px; 
                border-bottom: 3px solid #f4c30e; 
                display: inline-block; 
                padding-bottom: 5px; 
            }
            
            .student-info { 
                margin-bottom: 30px; 
                background: #eee; 
                padding: 10px; 
                border-radius: 5px; 
            }
            
            .course-item { 
                margin-bottom: 20px; 
                border: 1px solid #ddd; 
                padding: 15px; 
                page-break-inside: avoid; /* Evita quebrar o bloco no meio da página */
            }
            
            .course-header { 
                background-color: #f4c30e; 
                color: white; 
                padding: 5px 10px; 
                font-weight: bold; 
                font-size: 14pt; 
                margin-bottom: 10px; 
            }
            
            .info-row { 
                margin-bottom: 5px; 
                font-size: 10pt; 
                color: #555; 
            }
            
            .label { 
                font-weight: bold; 
                color: #333; 
            }
            
            .desc { 
                font-size: 11pt; 
                text-align: justify; 
                margin-top: 10px; 
                color: #444; 
                border-top: 1px solid #eee; 
                padding-top: 10px; 
            }
            
            .price { 
                font-size: 14pt; 
                font-weight: bold; 
                color: #3f4e6d; 
                text-align: right; 
                margin-top: 10px; 
            }
            
            .no-data { 
                text-align: center; 
                padding: 50px; 
                font-size: 14pt; 
                color: #999; 
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>Relatório de Cursos Adquiridos</h1>
        </div>

        <div class="student-info">
            <strong>Aluno:</strong> <?= htmlspecialchars($data['user']->getUsername()) ?><br>
            <strong>Data de Emissão:</strong> <?= date('d/m/Y') ?>
        </div>

        <?php if (empty($data['courses'])): ?>
            <div class="no-data">Nenhum curso adquirido encontrado.</div>
        <?php else: ?>
            <?php foreach ($data['courses'] as $item): ?>
                <div class="course-item">
                    <!-- Título do Curso -->
                    <div class="course-header"><?= htmlspecialchars($item->product_name) ?></div>
                    
                    <!-- Informações Principais -->
                    <div class="info-row">
                        <span class="label">Pedido:</span> #<?= $item->order_id ?> &nbsp;|&nbsp; 
                        <span class="label">Data da Compra:</span> <?= date('d/m/Y', strtotime($item->order_date)) ?> &nbsp;|&nbsp;
                        <span class="label">Status:</span> <?= ucfirst($item->order_status) ?>
                    </div>
                    
                    <!-- Descrição do Curso -->
                    <div class="desc">
                        <?= nl2br(htmlspecialchars($item->product_description)) ?>
                    </div>

                    <!-- Preço e Quantidade -->
                    <div class="price">
                        Valor Pago: R$ <?= number_format($item->product_price, 2, ',', '.') ?>
                        <br>
                        <small style="font-size: 10pt; color: #666; font-weight: normal;">Qtd: <?= $item->product_quantity ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </body>
</html>
