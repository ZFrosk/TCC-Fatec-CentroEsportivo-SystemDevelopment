<?php $this->view("centro_esportivo/layouts/header", $data); ?>

    <section class="container single-product my-5 pt-5">
        <div class="row mt-5">
            <div class="col-lg-5 col-md-6 col-sm-12">
                <img class="img-fluid w-100 pb-1" id="mainimg" src="<?= ASSETS ?>admin/imgs/<?= htmlspecialchars($data['course']->getProductImage()) ?>" />
                
                <div class="small-img-group">
                    <?php if ($data['course']->getProductImage2()): ?>
                        <div class="small-img-col">
                            <img src="<?= ASSETS ?>admin/imgs/<?= htmlspecialchars($data['course']->getProductImage2()) ?>" width="100%" class="small-img" />
                        </div>
                    <?php endif; ?>
                    <?php if ($data['course']->getProductImage3()): ?>
                        <div class="small-img-col">
                            <img src="<?= ASSETS ?>admin/imgs/<?= htmlspecialchars($data['course']->getProductImage3()) ?>" width="100%" class="small-img" />
                        </div>
                    <?php endif; ?>
                    <?php if ($data['course']->getProductImage4()): ?>
                        <div class="small-img-col">
                            <img src="<?= ASSETS ?>admin/imgs/<?= htmlspecialchars($data['course']->getProductImage4()) ?>" width="100%" class="small-img" />
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-12">
                <h3 class="py-4"><?= htmlspecialchars($data['course']->getProductName()) ?></h3>
                <h2>R$<?= number_format($data['course']->getProductPrice(), 2, ',', '.') ?></h2>
                
                <form method="POST" action="<?= ROOT ?>shoppingCart/add">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($data['course']->getProductId()) ?>" />
                    <button type="submit" class="buy-btn">Adicionar ao carrinho</button>
                </form>

                <h4 class="mt-5 mb-5">Detalhes das aulas</h4>
                <span>
                    <?= nl2br(htmlspecialchars($data['course']->getProductDescription())) ?>
                </span>
            </div>
        </div>
    </section>

    <section id="related-products" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h3 id="h3Matricula">Outros cursos</h3>
            <hr class="mx-auto">
        </div>
        <div class="row mx-auto container">

            <?php if (!empty($data['other_courses'])): ?>
                <?php foreach ($data['other_courses'] as $otherCourse): ?>
                    <div onclick="window.location.href='<?= ROOT ?>product/show/<?= $otherCourse->getProductId() ?>';" class="product text-center col-lg-3 col-md-4 col-sm-12">
                        <img class="img-fluid mb-3" src="<?= ASSETS ?>centro_esportivo/imgs/<?= htmlspecialchars($otherCourse->getProductImage()) ?>" />
                        <h5 class="p-name"><?= htmlspecialchars($otherCourse->getProductName()) ?></h5>
                        <h4 class="p-price">R$<?= number_format($otherCourse->getProductPrice(), 2, ',', '.') ?></h4>
                        <button class="buy-btn">Ver Curso</button>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhum outro curso disponível no momento.</p>
            <?php endif; ?>

        </div>
    </section>

    <script>
        var mainimg = document.getElementById("mainimg");
        var smallimg = document.getElementsByClassName("small-img");
        for (let i = 0; i < smallimg.length; i++) {
            smallimg[i].onclick = function() {
                mainimg.src = smallimg[i].src;
            }
        }
    </script>

<?php $this->view("centro_esportivo/layouts/footer", $data); ?>