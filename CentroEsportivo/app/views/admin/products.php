<!-- HEADER -->
<?php $this->view("admin/layouts/headerAdmin", $data); ?>

<div class="d-flex">
    <!-- SIDEMENU -->
    <?php $this->view("admin/layouts/sidemenuAdmin", $data); ?>

    <!-- CONTEÚDO PRINCIPAL -->
    <div class="flex-grow-1 p-4">
        <h3>Registro de Cursos</h3>

        <!-- MENSAGENS -->
        <?php if (!empty($_GET['edit_success'])): ?>
            <p class="text-center text-success"><?= htmlspecialchars($_GET['edit_success']) ?></p>
        <?php elseif (!empty($_GET['edit_failed'])): ?>
            <p class="text-center text-danger"><?= htmlspecialchars($_GET['edit_failed']) ?></p>
        <?php endif; ?>

        <?php if (!empty($_GET['delete_success'])): ?>
            <p class="text-center text-success"><?= htmlspecialchars($_GET['delete_success']) ?></p>
        <?php elseif (!empty($_GET['delete_failed'])): ?>
            <p class="text-center text-danger"><?= htmlspecialchars($_GET['delete_failed']) ?></p>
        <?php endif; ?>

        <?php if (!empty($_GET['product_created'])): ?>
            <p class="text-center text-success"><?= htmlspecialchars($_GET['product_created']) ?></p>
        <?php elseif (!empty($_GET['product_failed'])): ?>
            <p class="text-center text-danger"><?= htmlspecialchars($_GET['product_failed']) ?></p>
        <?php endif; ?>

        <?php if (!empty($_GET['images_updated'])): ?>
            <p class="text-center text-success"><?= htmlspecialchars($_GET['images_updated']) ?></p>
        <?php elseif (!empty($_GET['images_failed'])): ?>
            <p class="text-center text-danger"><?= htmlspecialchars($_GET['images_failed']) ?></p>
        <?php endif; ?>

        <!-- TABELA DE CURSOS -->
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Imagem</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Categoria</th>
                        <th>Cor</th>
                        <th>Editar</th>
                        <th>Deletar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['products'])): ?>
                        <?php foreach ($data['products'] as $product): ?>
                            <tr>
                                <td><?= $product->getProductId(); ?></td>
                                
                                <td><img src="<?= ASSETS ?>admin/imgs/<?= $product->getProductImage(); ?>" width="70" height="70" /></td>                                <td><?= htmlspecialchars($product->getProductName()); ?></td>
                                <td>R$ <?= number_format($product->getProductPrice(), 2, ',', '.'); ?></td>
                                <td><?= htmlspecialchars($product->getProductCategory()); ?></td>
                                <td><?= htmlspecialchars($product->getProductColor()); ?></td>
                                
                                <td>
                                    <a class="btn btn-primary btn-sm" href="<?= ROOT ?>adminProduct/edit/<?= $product->getProductId(); ?>">
                                        Editar
                                    </a>
                                </td>
                                <td>
                                    <a class="btn btn-danger btn-sm"
                                    href="<?= ROOT ?>adminProduct/delete/<?= $product->getProductId() ?>"
                                    onclick="return confirm('Tem certeza que deseja deletar este curso?')">
                                        Deletar
                                    </a>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center">Nenhum curso encontrado.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="<?= ROOT ?>adminProduct/create" class="btn btn-success">+ Adicionar Curso</a>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<?php $this->view("admin/layouts/footerAdmin", $data); ?>
