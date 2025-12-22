<?php $this->view("admin/layouts/headerAdmin", $data); ?>

<div class="d-flex">
    <?php $this->view("admin/layouts/sidemenuAdmin", $data); ?>

    <div class="flex-grow-1 p-4">
        <h3>Adicionar Novo Curso</h3>

        <?php if (!empty($data['error'])): ?>
            <div class="alert alert-danger"><?= $data['error'] ?></div>
        <?php elseif (!empty($data['success'])): ?>
            <div class="alert alert-success"><?= $data['success'] ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" action="<?= ROOT ?>adminproduct/store" novalidate>
            
            <div class="mb-3">
                <label>Nome do Curso</label>
                <input type="text" id="prod-name" name="name" class="form-control" required>
                <p class="form-error">Insira o nome do curso.</p>
            </div>

            <div class="mb-3">
                <label>Descrição</label>
                <textarea id="prod-desc" name="description" class="form-control" rows="4" required></textarea>
                <p class="form-error">Insira uma descrição.</p>
            </div>

            <div class="mb-3">
                <label>Preço</label>
                <input type="number" id="prod-price" step="0.01" name="price" class="form-control" required>
                <p class="form-error">Defina o preço.</p>
            </div>

            <div class="mb-3">
                <label>Categoria</label>
                <input type="text" id="prod-cat" name="category" class="form-control" required>
                <p class="form-error">Defina a categoria.</p>
            </div>

            <div class="mb-3">
                <label>Cor</label>
                <input type="text" id="prod-color" name="color" class="form-control" required>
                <p class="form-error">Defina uma cor de destaque.</p>
            </div>

            <div class="mb-3">
                <label>Imagem 1 (Principal)</label>
                <input type="file" name="image1" class="form-control" required>
                <p class="form-error">A imagem principal é obrigatória.</p>
            </div>

            <div class="mb-3">
                <label>Imagem 2</label>
                <input type="file" name="image2" class="form-control">
            </div>
            <div class="mb-3">
                <label>Imagem 3</label>
                <input type="file" name="image3" class="form-control">
            </div>
            <div class="mb-3">
                <label>Imagem 4</label>
                <input type="file" name="image4" class="form-control">
            </div>

            <button type="submit" name="create_product" class="btn btn-primary">Criar Curso</button>
        </form>
    </div>
</div>

<?php $this->view("admin/layouts/footerAdmin", $data); ?>