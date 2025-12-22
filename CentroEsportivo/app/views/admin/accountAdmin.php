<!-- HEADER -->
<?php $this->view("admin/layouts/headerAdmin", $data); ?>
    <div class="d-flex">

        <!-- SIDEBAR -->
        <?php $this->view("admin/layouts/sidemenuAdmin", $data); ?>
        <div class="container mt-5">
            
            <div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4>Informações do Administrador</h4>
            </div>
            <div class="card-body">
                <p><strong>Nome:</strong> <?= htmlspecialchars($data['admin']->getAdminName()) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($data['admin']->getAdminEmail()) ?></p>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4>Alterar Senha</h4>
            </div>
            <div class="card-body">

                <?php if (!empty($data['message'])): ?>
                    <div class="alert alert-success text-center">
                        <?= htmlspecialchars($data['message']) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($data['error'])): ?>
                    <div class="alert alert-danger text-center">
                        <?= htmlspecialchars($data['error']) ?>
                    </div>
                <?php endif; ?>
                <form method="post" action="<?= ROOT ?>adminAccount/updatePassword" novalidate>
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Senha Atual</label>
                        <input type="password" class="form-control" id="admin-current-pass" name="current_password" required>
                        <p class="form-error">Insira a senha atual.</p>

                        <label for="new_password" class="form-label">Nova Senha</label>
                        <p class="form-error">Por favor, insira sua nova senha.</p>
                        <input type="password" id="admin-new-pass" class="form-control" name="new_password" required>
                                
                        <label for="confirm_password" class="form-label">Confirmar Nova Senha</label>
                        <p class="form-error">Por favor, confirme sua nova senha.</p>
                        <input type="password" id="admin-confirm-pass" class="form-control" name="confirm_password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Atualizar Senha</button>
                </form>
            </div>
        </div>
    </div>
</div>
        </div>
        
    </div>
<!-- FOOTER -->
<?php $this->view("admin/layouts/footerAdmin", $data); ?>
