<?php $this->view("centro_esportivo/layouts/header", $data); ?>

<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">LOGIN</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-auto container">
        
        <?php if (isset($data['error']) && !empty($data['error'])): ?>
            <div class="alert alert-danger text-center">
                <?= htmlspecialchars($data['error']) ?>
            </div>
        <?php endif; ?>

        <form class="login-form" id="login-form" method="POST" action="<?=ROOT?>user/login" novalidate>
            
            <div class="form-group">
                <label>Nome de Usuário</label>
                <input type="text" 
                       class="form-control" 
                       id="login-username" 
                       name="username" 
                       placeholder="Usuário" 
                       autocomplete="username" 
                       value="<?= isset($data['username']) ? htmlspecialchars($data['username']) : '' ?>" 
                       required/>
                <p class="form-error">Por favor, preencha seu usuário.</p>
            </div>

            <div class="form-group">
                <label>Senha</label>
                <input type="password" 
                       class="form-control" 
                       id="login-password" 
                       name="password" 
                       placeholder="Senha" 
                       required/>
                <p class="form-error">Por favor, preencha sua senha.</p>
            </div>

            <div class="form-group">
                <input type="submit" class="btn" id="login-btn" value="Login"/>
            </div>
            <br>
            
            <!-- Link para o método login() do LoginGoogleController -->
            <a href="<?= ROOT ?>logingoogle/login">
                <img src="https://developers.google.com/identity/images/btn_google_signin_dark_normal_web.png" alt="Login com Google">
            </a>

            <div class="form-group">
                <a id="register-url" href="<?=ROOT?>user/signup" class="btn">Não possui uma conta? Cadastre-se.</a>
            </div>
        </form>
    </div>
</section>

<?php $this->view("centro_esportivo/layouts/footer", $data); ?>