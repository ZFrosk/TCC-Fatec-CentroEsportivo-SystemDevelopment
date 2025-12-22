<?php /** @var array $data */ $this->view("centro_esportivo/layouts/header", $data);?>

<?php $this->view("centro_esportivo/layouts/header",$data);?>

        <!--HOME-->
        <section id="home">
            <div class="container">
                <h1>No <span>Esporte</span> cada desafio é uma <span id="span2">Conquista</span></h1>
                <p id="mensagemBanner">Não sinta medo de se colocar a prova, viva o agora, viva o esporte.</p>
                <button>Conheça-nos</button>
            </div>
        </section>

        <div id="h2Cursos">
            <br>
            <h2>MODALIDADES DO CENTRO ESPORTIVO</h2>
        </div>
        <hr class="mx-auto">

        <!--SESSÃO DOS CARDS DE MODALIDADES-->
        <section id="new" class="w-100 container">
            <div class="row p-0 m-0">
                <!--1º Card - Esportes Aquáticos-->
                <div class="one">
                    <img class="img-fluid" src="<?=ASSETS?>centro_esportivo/imgs/menu-background-esportes-aquaticos.jpg"/>
                    <div class="logo">
                        <img src="<?=ASSETS?>centro_esportivo/imgs/menu-esportes-aquaticos.png" alt="Esportes Aquáticos">
                    </div>
                    <div class="details">
                        <h2>Natação</h2>
                        <button class="text-uppercase">Saiba mais</button>
                    </div>
                </div>
        
                <!--2º Card - Karate-->
                <div class="one">
                    <img class="img-fluid" src="<?=ASSETS?>centro_esportivo/imgs/menu-background-karate.jpg"/>
                    <div class="logo">
                        <img src="<?=ASSETS?>centro_esportivo/imgs/menu-karate.png" alt="Karate">
                    </div>
                    <div class="details">
                        <h2>Karatê</h2>
                        <button class="text-uppercase">Saiba mais</button>
                    </div>
                </div>
        
                <!--3º Card - Dança-->
                <div class="one">
                    <img class="img-fluid" src="<?=ASSETS?>centro_esportivo/imgs/menu-background-danca.jpg"/>
                    <div class="logo">
                        <img src="<?=ASSETS?>centro_esportivo/imgs/menu-danca.png" alt="Dança">
                    </div>
                    <div class="details">
                        <h2>Dança</h2>
                        <button class="text-uppercase">Saiba mais</button>
                    </div>
                </div>
                
                <!--4º Card - Futebol-->
                <div class="one">
                    <img class="img-fluid" src="<?=ASSETS?>centro_esportivo/imgs/menu-background-escola-de-futebol.jpg"/>
                    <div class="logo">
                        <img src="<?=ASSETS?>centro_esportivo/imgs/menu-escola-de-futebol.png" alt="Futebol">
                    </div>
                    <div class="details">
                        <h2>Futebol</h2>
                        <button class="text-uppercase">Saiba mais</button>
                    </div>
                </div>
            </div>
        </section>   
        
        <br><br><br>
        <!--NOTICIAS DO CENTRO ESPORTIVO-->
        <div id="h2Noticias">
            <h2>NOTÍCIAS DO CENTRO ESPORTIVO</h2>
            <hr class="mx-auto">
        </div>
        <section id="brand" class="container">
            <div class="row">
                <div class="news-card col-lg-6 col-md-6 col-sm-12">
                    <img class="img-fluid" src="<?=ASSETS?>centro_esportivo/imgs/noticia1.png" alt="Notícia 1">
                    <h3>Semana de Segurança Aquática</h3>
                    <p>🌊 Prepare-se para a Semana da Segurança Aquática! 🏊♂
                        De 25 a 30 de novembro, nossos alunos vão aprender técnicas de sobrevivência na água! Mesmo preparados para nadar, é essencial saber como agir com o peso das roupas em situações inesperadas.<br>
                        
                        💡 Dica de Sobrevivência: Se cair na água vestido, mantenha a calma e tente flutuar de costas até encontrar apoio. A tranquilidade é sua melhor aliada! 🧘<br>                    
                        Vamos juntos garantir que todos estejam preparados! ✅
                        Para mais informações, acesse o site do INATI. 🔗</p>
                </div>
                <div class="news-card col-lg-6 col-md-6 col-sm-12">
                    <img class="img-fluid" src="<?=ASSETS?>centro_esportivo/imgs/noticia2.png" alt="Notícia 2">
                    <h3>Transição de Toucas da Natação</h3>
                    <p>Entre os dias 04 e 09 de novembro, teremos a semana oficial da transição de cores de touca no Centro Esportivo Porto Alvorada! 🏊♂🏊♀ É o momento de celebrar a evolução de cada aluno e marcar o avanço nos níveis de aprendizagem!

                        ✨ Não se esqueça de trazer sua nova touca e mostrar a todos sua evolução na natação.
                        
                        Nos vemos na piscina! 🌊💦</p>
                </div>
                <div class="news-card col-lg-6 col-md-6 col-sm-12">
                    <img class="img-fluid" src="<?=ASSETS?>centro_esportivo/imgs/noticia3.png" alt="Notícia 3">
                    <h3>Festival de Karatê</h3>
                    <p>No dia 23/11, às 9h ⏰, o Ginásio do Colégio Porto Alvorada será palco do nosso Festival de Karatê!<br><br>
                        Será o momento perfeito para celebrar a evolução dos nossos alunos 🥇 e a filosofia do karatê. Venha torcer e vibrar com os nossos atletas!</p>
                </div>
                <div class="news-card col-lg-6 col-md-6 col-sm-12">
                    <img class="img-fluid" src="<?=ASSETS?>centro_esportivo/imgs/noticia4.png" alt="Notícia 4">
                    <h3>Feliz Dia dos Professores</h3>
                    <p>Aos nossos queridos e amados professores, parabéns pela dedicação e amor na profissão, vocês são importantes!. Ser professor é acreditar no potencial de cada aluno e guiá-los rumo às suas melhores conquistas. Hoje celebramos aqueles que dedicam seu talento e paixão a transformar vidas por meio do esporte e da educação. No Centro Esportivo Porto Alvorada, cada treino é uma aula de disciplina, respeito e superação. 🏆

                        Feliz Dia dos Professores! 💚</p>
                </div>
            </div>
        </section>

        <!--CURSOS PARA COMPRA DO CENTRO ESPORTIVO-->
        <section id="featured" class="my-5 pb-5">
            <div class="container text-center mt-5 py-5">
                <h3 id="h3Matricula">SE MATRICULE PARA AS AULAS</h3>
                <hr class="mx-auto">
                <p>Matricule-se já e não deixe de perder nenhuma só novidade aqui no Centro Esportivo, aulas dinâmicas, práticas e orientadas por nossos professores!</p>
            </div>

            <!-- Cards de Cursos -->
            <div class="row mx-auto container-fluid">
                <?php if (!empty($data['produtos'])): ?>
                    <?php foreach ($data['produtos'] as $curso): ?>
                        <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                            
                            <img class="img-fluid mb-3" src="<?= ASSETS ?>admin/imgs/<?= htmlspecialchars($curso->getProductImage()) ?>" />
                            
                            <h4 class="p-name"><?= htmlspecialchars($curso->getProductName()) ?></h4>
                            <h4 class="p-price">R$ <?= number_format($curso->getProductPrice(), 2, ',', '.') ?></h4>
                            
                            <a href="<?= ROOT ?>product/show/<?= $curso->getProductId() ?>">
                                <button class="buy-btn">Ver Detalhes</button>
                            </a>

                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center">Nenhum curso disponível no momento.</p>
                <?php endif; ?>
            </div>

        </section>


        <!--BANNER-->
        <section id="bannerIndex" class="my-5 py-5">

            <div class="container">
                <h4>INSCRIÇÕES ABERTAS</h4>
                <h1>Nova Temporada de Aulas <br> Até 30% OFF</h1>
                <button class="text-uppercase">Ver Cursos</button>
            </div>
        </section>


        <!--PROFESSORES DO CENTRO ESPORTIVO-->
        <div class="container text-center mt-5 py-5">
            <h3 id="h3Professores">NOSSOS PROFESSORES</h3>
            <hr class="mx-auto">
            <p>Essas pessoas com talentos especiais e responsáveis por inspirar e ensinar os nossos alunos, educando, guiando e motivando no esporte!</p>
        </div>

        <section class="team-section">
            <div class="team-card">
                <img src="<?=ASSETS?>centro_esportivo/imgs/fabiola.png" alt="Alex Smith">
                <h3>FABÍOLA <br> SOUSA</h3>
                <p>Professora de Natação</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
                <div class="social-icons">
                    <i class="fab fa-facebook"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                </div>
            </div>
            <div class="team-card">
                <img src="<?=ASSETS?>centro_esportivo/imgs/cintya.png" alt="May Brown">
                <h3>CINTYA <br> BARROS</h3>
                <p>Professora de Yoga</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
                <div class="social-icons">
                    <i class="fab fa-facebook"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                </div>
            </div>
            <div class="team-card">
                <img src="<?=ASSETS?>centro_esportivo/imgs/erick.png" alt="Ann Richmond">
                <h3>ERICK <br> MOURA</h3>
                <p>Professor de Natação</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
                <div class="social-icons">
                    <i class="fab fa-facebook"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                </div>
            </div>
            <div class="team-card">
                <img src="<?=ASSETS?>centro_esportivo/imgs/daiana.png" alt="Roxie Swanson">
                <h3>DAINA MARCOANTONIO</h3>
                <p>Professora de Karatê</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
                <div class="social-icons">
                    <i class="fab fa-facebook"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                </div>
            </div>
        </section>

        <div class="container text-center mt-5 py-5">
            <h3 id="h3Localizacao">LOCALIZAÇÃO DO CENTRO ESPORTIVO</h3>
            <hr class="mx-auto">
            <p>Estamos situados na cidade de Jaú-SP, venha nos conhecer pessoalmente e participar das aulas!</p>
        </div>

        <!-- AQUI O MAPA VAI APARECER -->
        <div id="mapa" style="height:600px;"></div>
        
        
        <div class="facebook-button">
            <a href="https://www.facebook.com/centroesportivoportoalvorada" target="_blank">
                <i class="fab fa-facebook-f"></i> Curta nossa Fanpage do Centro Esportivo
            </a>
        </div>
<?php $this->view("centro_esportivo/layouts/footer",$data);?>

    