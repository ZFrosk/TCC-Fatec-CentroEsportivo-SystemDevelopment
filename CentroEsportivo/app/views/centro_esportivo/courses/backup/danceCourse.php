<!--HEADER-->
<?php $this->view("centro_esportivo/layouts/header",$data);?>

    <!--SESSÃO PARA A COMPRA DO CURSO-->
    <section class="container single-product my-5 pt-5">
        
        <div class="row mt-5">
            <div class="col-lg-5 col-md-6 col-sm-12">
                <img class="img-fluid w-100 pb-1" id="mainimg" src="<?=ASSETS?>centro_esportivo/imgs/dancaCompra1.png"/> 
                <div class="small-img-group">
                    <div class="small-img-col">
                        <img src="<?=ASSETS?>centro_esportivo/imgs/dancaCompra2.png" width="100%" class="small-img"/> 
                    </div>
                    <div class="small-img-col">
                        <img src="<?=ASSETS?>centro_esportivo/imgs/dancaCompra3.png" width="100%" class="small-img"/> 
                    </div>
                    <div class="small-img-col">
                        <img src="<?=ASSETS?>centro_esportivo/imgs/dancaCompra4.png" width="100%" class="small-img"/> 
                    </div>
                    <div class="small-img-col">
                        <img src="<?=ASSETS?>centro_esportivo/imgs/dancaCompra5.png" width="100%" class="small-img"/> 
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-12">
                <h3 class="py-4">AULAS DE DANÇA</h3>
                <h2>R$130,00</h2>                
                <input type="number" value="1"/>
                    <br><br>
                    <?php $course = $data['course'] ?? null; ?>
                    <?php if ($course): ?>
                    <form method="POST" action="<?= ROOT ?>/shoppingCart/add">
                        <input type="hidden" name="product_id" value="<?= htmlspecialchars($course->getProductId()) ?>" />
                        <button type="submit" class="buy-btn">Adicionar ao carrinho</button>
                    </form>
                <?php else: ?>
                    <p style="color:red;">Erro: curso não encontrado.</p>
                <?php endif; ?>

                <h4 class="mt-5 mb-5">Detalhes das aulas</h4>
                <span>
                    Detalhes do produto vai ser diponibilizados
                    Detalhes do produto vai ser diponibilizados
                    Detalhes do produto vai ser diponibilizados
                    Detalhes do produto vai ser diponibilizados
                    Detalhes do produto vai ser diponibilizados
                    Detalhes do produto vai ser diponibilizados
                    Detalhes do produto vai ser diponibilizados
                </span>
            </div>
        </div>
    </section>

    <!--SESSÃO DE OUTROS CURSOS PARA A COMPRA-->
    <section id="related-products" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h3 id="h3Matricula">Outros cursos</h3>
            <hr class="mx-auto">
        </div>
        <div class="row mx-auto container">

            <div onclick="window.location.href='<?= ROOT ?>/course/coursePage/karate';" class="product text-center col-lg-3 col-md-4 col-sm-12">
                <img class="img-fluid mb-3" src="<?=ASSETS?>centro_esportivo/imgs/menu-background-karate.jpg"/> 
                <h4 class="p-name">Aulas de Karatê</h5>
                <h4 class="p-price">R$180,50</h4>
                <button class="buy-btn">Matricular</button>
            </div>

            <div onclick="window.location.href='<?= ROOT ?>/course/coursePage/swimming';" class="product text-center col-lg-3 col-md-4 col-sm-12">
                <img class="img-fluid mb-3" src="<?=ASSETS?>centro_esportivo/imgs/menu-background-esportes-aquaticos.jpg"/>
                <h4 class="p-name">Aulas Aquáticas</h5>
                <h4 class="p-price">R$150,00</h4>
                <button class="buy-btn">Matricular</button>
            </div>

            <div onclick="window.location.href='<?= ROOT ?>/course/coursePage/soccer';" class="product text-center col-lg-3 col-md-4 col-sm-12">
                <img class="img-fluid mb-3" src="<?=ASSETS?>centro_esportivo/imgs/menu-background-escola-de-futebol.jpg"/> 
                <h4 class="p-name">Aulas de Futebol</h5>
                <h4 class="p-price">R$200,00</h4>
                <button class="buy-btn">Matricular</button>
            </div>  
        </div>
    </section>

    <!--SCRIPT DO JS PARA A TROCA DE IMAGENS QUANDO CLICAR-->
    <script>
        var mainimg = document.getElementById("mainimg");
        var smallimg = document.getElementsByClassName("small-img"); 

        for(let i=0; i < 4; i++){
            smallimg[i].onclick = function(){
            mainimg.src = smallimg[i].src;
            }
        }   
    </script>

<!--FOOTER-->
<?php $this->view("centro_esportivo/footer",$data);?>
