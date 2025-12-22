<!-- HEADER -->
<?php $this->view("admin/layouts/headerAdmin", $data); ?>

<div class="d-flex">
    <!-- SIDEMENU -->
    <?php $this->view("admin/layouts/sidemenuAdmin", $data); ?>

    <!-- CONTEÚDO PRINCIPAL -->
    <div class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
            <h2>Ajuda e Suporte</h2>
        </div>

        <div class="container">
            <p><strong>ID do Administrador:</strong> <?= htmlspecialchars($data['admin']->getAdminId()) ?></p>
            <p><strong>Nome:</strong> <?= htmlspecialchars($data['admin']->getAdminName()) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($data['admin']->getAdminEmail()) ?></p>
        </div>
    </div>
</div>

<!-- FOOTER -->
<?php $this->view("admin/layouts/footerAdmin", $data); ?>
