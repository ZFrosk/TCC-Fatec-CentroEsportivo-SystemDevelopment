<!--HEADER-->
<?php $this->view("centro_esportivo/layouts/header",$data);?>

    <!--REGISTRAR-->
    <section class="my-5 py-5">
        <div class="container text-center mt-3 pt-5">
            <h2 class="form-weight-bold">REGISTRAR</h2>
            <hr class="mx-auto">
        </div>

        <div class="mx-auto container">

            <?php if (isset($data['error']) && !empty($data['error'])): ?>
                <div class="alert alert-danger text-center">
                    <?= htmlspecialchars($data['error']) ?>
                </div>
            <?php endif; ?>
        
            <form id="register-form" method="POST" novalidate action="<?=ROOT?>user/signup">
                <div class="form-group">
                    <label>Nome</label>
                    <p class="form-error">Por favor, preencha o nome de Usuário.</p>
                    <input type="text" class="form-control" id="register-name" name="username" placeholder="Nome" value="<?= isset($data['username']) ? htmlspecialchars($data['username']) : '' ?>" required/>
                </div>
                
                <div class="form-group">
                    <label>E-mail</label>
                    <p class="form-error">Por favor, preencha o e-mail.</p>
                    <input type="email" class="form-control" id="register-email" name="email" placeholder="Email" value="<?= isset($data['email']) ? htmlspecialchars($data['email']) : '' ?>" required/>
                </div>

                <div class="form-group">
                    <label>Senha</label>
                    <p class="form-error">Por favor, preencha a senha.</p>
                    <input type="password" class="form-control" id="register-password" name="password" placeholder="Senha" required/>
                </div>

                <div class="form-group">
                    <label>Confirmar Senha</label>
                    <p class="form-error">Por favor, confirme sua senha.</p>
                    <input type="password" class="form-control" id="register-confirm-password" name="password_confirm" placeholder="Confirme a Senha" required/>
                </div>

                <div class="form-group">
                    <input type="submit" class="btn" id="register-btn" value="Registrar-se"/>
                </div>
                
                <div class="form-group">
                    <a id="login-url" href="<?=ROOT?>user/login" class="btn">Já possui uma conta? Entre na sua conta.</a>
                </div>

                <!-- Link para o método login() do LoginGoogleController -->
                <a href="<?= ROOT ?>logingoogle/login">
                    <img src="https://developers.google.com/identity/images/btn_google_signin_dark_normal_web.png" alt="Login com Google">
                </a>
            </form>
        </div>
    </section>

<!--FOOTER-->
<?php $this->view("centro_esportivo/layouts/footer",$data);?>



