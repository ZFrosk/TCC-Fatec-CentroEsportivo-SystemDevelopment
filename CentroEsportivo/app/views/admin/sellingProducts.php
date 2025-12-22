<!-- HEADER -->
<?php $this->view("admin/layouts/headerAdmin", $data); ?>

    <div class="d-flex">
        <!-- SIDEMENU -->
        <?php $this->view("admin/layouts/sidemenuAdmin", $data); ?>

        <!-- CONTEÚDO PRINCIPAL -->
        <div class="flex-grow-1 p-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Relatórios de Vendas</h2>
            </div>

            <div class="row">
                <div class="col-lg-8 col-md-12 mx-auto">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-dark text-white">
                            <h6 class="m-0 font-weight-bold">Cursos Mais Vendidos (Gráfico)</h6>
                        </div>
                        <div class="card-body">
                            <!-- ONDE O GRÁFICO SERÁ DESENHADO -->
                            <div id="chart"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- IMPORTANTE: Biblioteca ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- PASSANDO A ROTA DO PHP PARA O JAVASCRIPT -->
    <script>
        // Cria uma constante global que o arquivo .js externo consegue ler
        const CHART_API_URL = "<?= ROOT ?>adminsales/chartData";
    </script>

    <!-- SEU SCRIPT PERSONALIZADO -->
    <!-- Ajuste o caminho se o arquivo estiver em outra pasta -->
    <script src="<?= ASSETS ?>admin/js/pizzaGraficApexCharts.js" defer></script>

<!-- FOOTER -->
<?php $this->view("admin/layouts/footerAdmin", $data); ?>