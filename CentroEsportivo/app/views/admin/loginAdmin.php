<!-- HEADER -->
<?php $this->view("admin/layouts/headerAdmin", $data); ?>

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
            <h2 class="text-center mb-4">Login Administrativo</h2>

            <!-- Mensagem de erro, se houver -->
            <?php if (!empty($data['error'])): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($data['error']); ?>
                </div>
            <?php endif; ?>

            <!-- Formulário de Login -->
            <form action="<?= ROOT ?>adminlogin/login" method="POST" novalidate>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <p class="form-error">Por favor, preencha o e-mail.</p>
                    <input type="email" class="form-control" id="admin-email" name="email" placeholder="Digite seu e-mail" value="<?= isset($data['email']) ? htmlspecialchars($data['email']) : '' ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Senha</label>
                    <p class="form-error">Por favor, preencha a senha.</p>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Digite sua senha" required>
                </div>
                <button type="submit" name="login_btn" class="btn btn-primary w-100">Entrar</button>
            </form>

            <!-- Link para voltar ao site principal -->
            <div class="text-center mt-3">
                <a href="<?= ROOT ?>home" class="text-decoration-none">Voltar para o site</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- FOOTER -->
<?php $this->view("admin/layouts/footerAdmin", $data); ?>
