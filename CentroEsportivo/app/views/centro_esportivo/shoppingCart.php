<?php /** @var array $data */ $this->view("centro_esportivo/layouts/header", $data);?>


<!--HEADER-->
<?php $this->view("centro_esportivo/layouts/header", $data); ?>

<section class="cart container my-5 py-5">
    <div class="container mt-5">
        <h2 class="font-weight-bold">Seu Carrinho</h2>
        <hr>
    </div>

    <table class="mt-5 pt-5">
        <tr>
            <th>Cursos</th>
            <th>Quantidade</th>
            <th>Subtotal</th>
        </tr>

        <?php if (!empty($data['cart'])): ?>
            <?php foreach ($data['cart'] as $item): ?>
                <tr>
                    <td>
                        <div class="product-info">
                            <img src="<?= ASSETS ?>admin/imgs/<?= htmlspecialchars($item['product_image']) ?>" alt="Imagem do Curso" />
                            <div>
                                <p><?= htmlspecialchars($item['product_name']) ?></p>
                                <small><span>R$</span><?= number_format($item['product_price'], 2, ',', '.') ?></small>
                                <br>
                                <form method="POST" action="<?= ROOT ?>shoppingCart/remove">
                                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>" />
                                    <input type="submit" name="remove_product" class="remove-btn" value="Remover" />
                                </form>
                            </div>
                        </div>
                    </td>

                    <td>
                        <form method="POST" action="<?= ROOT ?>shoppingCart/edit">
                            <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>" />
                            <input type="number" name="product_quantity" value="<?= $item['product_quantity'] ?>" min="1" class="cart-quantity-input" />
                            <input type="submit" class="edit-btn" value="Editar" name="edit_quantity" />
                        </form>
                    </td>

                    <td>
                        <span>R$</span>
                        <span class="product-price">
                            <?= number_format($item['product_price'] * $item['product_quantity'], 2, ',', '.') ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3" style="text-align: center;">Seu carrinho está vazio.</td>
            </tr>
        <?php endif; ?>
    </table>

    <div class="cart-total">
            <table>
                <tr>
                    <td>Total</td>
                    <td>R$ <?= number_format($data['total'] ?? 0, 2, ',', '.') ?></td>
                </tr>
            </table>
        </div>

    <?php if (!empty($data['cart'])): ?>
        <div class="checkout-container">
            <form method="POST" action="<?= ROOT ?>/payment/process">
                <input type="submit" class="btn checkout-btn" value="Fechar Pedido" name="checkout" />
            </form>
        </div>
    <?php endif; ?>
</section>

<!--FOOTER-->
<?php $this->view("centro_esportivo/layouts/footer", $data); ?>
