<!-- HEADER -->
<?php $this->view("centro_esportivo/layouts/header", $data); ?>

<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="font-weight-bold">REVISÃO DE COMPRA</h2>
        <hr class="mx-auto">
    </div>

    <div class="mx-auto container text-center">
        <p><strong>Total a pagar: R$ <?= number_format($data['total'] ?? 0, 2, ',', '.') ?></strong></p>

        <?php if (($data['total'] ?? 0) > 0): ?>
            <form method="POST" action="<?= ROOT ?>payment/confirm">
                <input type="submit" class="btn btn-primary mt-3" value="Prossseguir Pagamento" />
            </form>
        <?php endif; ?>
    </div>
</section>

<!-- FOOTER -->
<?php $this->view("centro_esportivo/layouts/footer", $data); ?>
