<!-- HEADER -->
<?php $this->view("centro_esportivo/layouts/header", $data); ?>

    <div class="container my-5 py-5 text-center">
        <h2 class="text-danger mt-5">Ops! Algo deu errado.</h2>
        <p class="lead">Não foi possível processar seu pagamento.</p>
        
        <div class="alert alert-warning mx-auto" style="max-width: 600px;">
            <strong>Detalhe do erro:</strong><br>
            <?= htmlspecialchars($data['error_message']) ?>
        </div>

        <a href="<?= ROOT ?>shoppingCart" class="btn btn-primary mt-3">Voltar ao Carrinho</a>
    </div>

<!-- FOOTER -->
<?php $this->view("centro_esportivo/layouts/footer", $data); ?>