<?php $this->view("admin/layouts/headerAdmin", $data); ?>

<div class="d-flex">
    <?php $this->view("admin/layouts/sidemenuAdmin", $data); ?>

    <div class="container mt-5 flex-grow-1 p-4">
        <h2 class="mb-4">Editar Curso</h2>

        <?php if (!empty($_GET['edit_failed'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_GET['edit_failed']); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= ROOT ?>adminproduct/update" enctype="multipart/form-data" novalidate>

            <input type="hidden" name="product_id" value="<?= $data['product']->getProductId(); ?>"/>

            <div class="mb-3"> <label for="product-name">Nome do Curso</label>
                <input type="text" 
                       class="form-control" 
                       id="product-name" 
                       name="title" 
                       value="<?= htmlspecialchars($data['product']->getProductName()); ?>" 
                       required>
                <p class="form-error">O nome não pode ficar vazio.</p>
            </div>

            <div class="mb-3">
                <label for="product-description">Descrição do Curso</label>
                <textarea class="form-control" 
                          id="product-description" 
                          name="description" 
                          rows="4" 
                          required><?= htmlspecialchars($data['product']->getProductDescription()); ?></textarea>
                <p class="form-error">A descrição é obrigatória.</p>
            </div>

            <div class="mb-3">
                <label for="product-price">Preço do Curso</label>
                <input type="number" step="0.01"
                       class="form-control" 
                       id="product-price" 
                       name="price" 
                       value="<?= htmlspecialchars($data['product']->getProductPrice()); ?>" 
                       required>
                <p class="form-error">Defina um preço.</p>
            </div>

            <div class="mb-3">
                <label for="category">Categoria do Curso</label>
                <select class="form-select" name="category" id="category" required>
                    <option value="">Selecione uma Categoria</option>
                    <option value="esporte_aquatico" <?= $data['product']->getProductCategory() === "esporte_aquatico" ? "selected" : "" ?>>Esporte Aquático</option>
                    <option value="esporte_bola" <?= $data['product']->getProductCategory() === "esporte_bola" ? "selected" : "" ?>>Esporte com Bola</option>
                    <option value="esporte_combate" <?= $data['product']->getProductCategory() === "esporte_combate" ? "selected" : "" ?>>Esporte de Combate</option>
                    <option value="esporte_danca" <?= $data['product']->getProductCategory() === "esporte_danca" ? "selected" : "" ?>>Esporte de Dança</option>
                    <option value="basquete" <?= $data['product']->getProductCategory() === "basquete" ? "selected" : "" ?>>Basquete</option>
                </select>
                <p class="form-error">Selecione uma categoria.</p>
            </div>

            <div class="mb-3">
                <label for="product-color">Cor do Curso</label>
                <input type="text" 
                       class="form-control" 
                       id="product-color" 
                       name="product_color" 
                       value="<?= htmlspecialchars($data['product']->getProductColor()); ?>"
                       required>
                <p class="form-error">Defina a cor.</p>
            </div>

            <br>
            <button type="submit" name="editar_btn" class="btn btn-primary">Editar e Salvar</button>
        </form>
    </div>
</div>

<?php $this->view("admin/layouts/footerAdmin", $data); ?>