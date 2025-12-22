<?php $this->view("centro_esportivo/layouts/header", $data);?>

    <section id="contact" class="container my-5 py-5">
        <div class="container text-center mt-5">
            <h3>Contate-nos</h3>
            <hr class="mx-auto">
            <p class="w-50 mx-auto">
                Telefone: <span>(14)3621-6779</span>
            </p>
            <p class="w-50 mx-auto">
                Email: <span>centroesportivo@portoalvorada.com.br</span>
            </p>
            <p class="w-50 mx-auto">
                A equipe do Centro Esportivo irá responder a sua mensagem o mais breve possível! Nós agradecemos pela atenção.
            </p>
        </div>

        <div class="s-12 m-12 l-4 center">
            
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert alert-success text-center" style="padding: 15px; margin-bottom: 20px; background-color: #d4edda; color: #155724; border-radius: 5px;">
                    <?= htmlspecialchars($_SESSION['flash_success']) ?>
                </div>
                <?php unset($_SESSION['flash_success']); ?>
            <?php endif; ?>

            <?php if (isset($data['error'])): ?>
                <div class="alert alert-danger text-center" style="padding: 15px; margin-bottom: 20px; background-color: #f8d7da; color: #721c24; border-radius: 5px;">
                    <?= htmlspecialchars($data['error']) ?>
                </div>
            <?php endif; ?>

            <form name="contactForm" class="customform" method="post" novalidate>
                <div class="s-12">
                    <div class="margin">
                        
                        <div class="s-12 form-group">
                            <input name="email" id="contact-email" class="required email form-control" placeholder="Seu Email" type="text" required value="<?= isset($data['old_email']) ? htmlspecialchars($data['old_email']) : '' ?>">
                            <p class="form-error email-error">Por favor, insira o seu e-mail.</p>
                        </div>

                        <div class="s-12 form-group">
                            <input name="name"
                                   id="contact-name"
                                   class="name form-control" 
                                   placeholder="Seu Nome" 
                                   type="text" 
                                   required
                                   value="<?= isset($data['old_name']) ? htmlspecialchars($data['old_name']) : '' ?>">
                            <p class="form-error name-error">Por favor, insira o seu nome.</p>
                        </div>

                    </div>
                </div>

                <div class="s-12 form-group"> 
                    <input name="subject" 
                          id="contact-subject"
                           class="subject form-control" 
                           placeholder="Assunto" 
                           type="text" 
                           required
                           value="<?= isset($data['old_subject']) ? htmlspecialchars($data['old_subject']) : '' ?>">
                    <p class="form-error subject-error">Insira o assunto.</p>
                </div>

                <div class="s-12 form-group">
                    <textarea name="message" 
                              id="contact-message"
                              class="required message form-control" 
                              placeholder="Sua mensagem" 
                              rows="3" 
                              required><?= isset($data['old_message']) ? htmlspecialchars($data['old_message']) : '' ?></textarea>
                    <p class="form-error message-error">Insira a sua mensagem.</p>
                </div>

                <div class="s-12">
                    <button class="s-12 submit-form button background-primary text-white" type="submit">ENVIAR</button>
                </div>
            </form>
        </div>          
    </section>

<?php $this->view("centro_esportivo/layouts/footer",$data);?>