<!--HEADER-->
<?php /** @var array $data */ $this->view("centro_esportivo/layouts/header", $data);?>

<?php $this->view("centro_esportivo/layouts/header", $data); ?>

    <!-- CONTA DE USUÁRIO -->
    <section class="my-5 py-5">
        <div class="row container mx-auto">

            <div class="text-center mt-3 pt-5 col-lg-6 col-md-12 col-sm-12">
                <h3 class="font-weight-bold">Informações da Conta</h3>
                <hr class="mx-auto">
                <div class="account-info">
                    <!-- FOTO DE PERFIL -->
                    <div class="profile-pic mb-3">
                        <?php 
                            // Se tiver foto salva (Google), usa ela. Senão, usa uma padrão.
                            $userPic = $data['user']->getPicture();
                            if ($userPic) {
                                echo '<img src="' . htmlspecialchars($userPic) . '" alt="Foto de Perfil" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #f4c30e;">';
                            } else {
                                // Imagem padrão (você pode colocar um ícone do FontAwesome ou uma imagem local)
                                echo '<i class="fas fa-user-circle" style="font-size: 100px; color: #ccc;"></i>';
                            }
                        ?>
                    </div>

                    <p><strong>Usuário:</strong> <span style="color: black;"><?= htmlspecialchars($data['user']->getUsername()); ?></span></p>
                    <p><strong>Email:</strong> <span style="color: black;"><?= htmlspecialchars($data['user']->getEmail()); ?></span></p>
                    
                    <!-- Se quiser mostrar se é uma conta Google ou Local -->
                    <?php if($data['user']->getOauthProvider() == 'google'): ?>
                        <p><small class="text-muted"><i class="fab fa-google"></i> Conta vinculada ao Google</small></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="text-center mt-3 pt-4 col-lg-6 col-md-12 col-sm-12">
                
                <?php if (!empty($data['message'])): ?>
                    <div class="alert alert-success text-center mb-3">
                        <?= htmlspecialchars($data['message']) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($data['error'])): ?>
                    <div class="alert alert-danger text-center mb-3">
                        <?= htmlspecialchars($data['error']) ?>
                    </div>
                <?php endif; ?>
                <form id="account-form" method="post" action="<?= ROOT ?>account/updatePassword" novalidate>   
                    <h3>Alterar senha da conta</h3>
                    <hr class="mx-auto">
                    
                    <div class="form-group">
                        <label>Senha Atual</label>
                        <p class="form-error">Por favor, insira sua senha atual.</p>
                        <input type="password" id="current-pass" class="form-control" name="current_password" placeholder="Senha Atual" required>
                    </div>

                    <div class="form-group">
                        <label>Nova Senha</label>
                        <p class="form-error">Por favor, insira sua nova senha.</p>
                        <input type="password" id="new-pass" class="form-control" name="new_password" placeholder="Nova Senha" required>
                    </div>
                    <div class="form-group">
                        <label>Confirmar Senha</label>
                        <p class="form-error">Por favor, confirme sua nova senha.</p>
                        <input type="password" id="confirm-pass" class="form-control" name="confirm_password" placeholder="Confirme sua Senha" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="submit" value="Mudar senha" class="btn" id="change-pass-btn">
                    </div>
                </form>
            </div>

        </div>
    </section>

    <!-- PEDIDOS -->
    <section id="orders" class="orders container my-5 py-3">
        <div class="container mt-2">
            <h2 class="font-weight-bold text-center">SEUS PEDIDOS</h2>
            <hr class="mx-auto">
        </div>

        <table class="mt-5 pt-5">
            <tr>
                <th>Pedido Id</th>
                <th>Preço do Pedido</th>
                <th>Status do Pedido</th>
                <th>Data do Pedido</th>
                <th>Detalhes do pedido</th>
            </tr>

            <?php if (!empty($data['orders'])): ?>
                <?php foreach ($data['orders'] as $order): ?>
                    <tr>
                        <td><?= $order->getOrderId() ?></td>
                        <td>R$ <?= number_format($order->getOrderCost(), 2, ',', '.') ?></td>
                        <td><?= $order->getOrderStatus() ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($order->getOrderDate())) ?></td>
                        <td>
                            <form method="POST" action="<?= ROOT ?>order/details">
                                <input type="hidden" name="order_id" value="<?= $order->getOrderId() ?>">
                                <input class="btn order-details-btn" name="order_details_btn" type="submit" value="Detalhes">
                            </form>

                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">Nenhum pedido encontrado.</td>
                    </tr>
                <?php endif; ?>
        </table>
    </section>

    <div class="text-center mt-4">
        <a href="<?= ROOT ?>userpdf/cursos" class="btn btn-primary">Gerar PDF - Cursos Comprados</a>
        <a href="<?= ROOT ?>userpdf/dados" class="btn btn-secondary">Gerar PDF - Meus Dados</a>
    </div>
<!-- FOOTER -->
<?php $this->view("centro_esportivo/layouts/footer", $data); ?>
