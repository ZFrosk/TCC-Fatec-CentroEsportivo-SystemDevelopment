document.addEventListener("DOMContentLoaded", function() {
    
    // Verifica se a URL foi definida (segurança)
    if (typeof CHART_API_URL === 'undefined') {
        console.error("A URL da API do gráfico não foi definida.");
        return;
    }

    // Busca os dados no nosso endpoint usando a variável global
    fetch(CHART_API_URL)
    .then(response => response.json())
    .then(dados => {
        if (dados.length > 0) {
            gerar_grafico(dados);
        } else {
            const chartContainer = document.getElementById("chart");
            if (chartContainer) {
                chartContainer.innerHTML = "<p class='text-center mt-3 p-5 text-muted'>Ainda não há vendas registradas para gerar o gráfico.</p>";
            }
        }
    })
    .catch(error => {
        console.error("Erro ao carregar gráfico:", error);
        const chartContainer = document.getElementById("chart");
        if (chartContainer) {
            chartContainer.innerHTML = "<p class='text-center text-danger mt-3 p-5'>Erro de conexão ao carregar dados do gráfico.</p>";
        }
    });

    function gerar_grafico(dados) {
        var valores = [];
        var legendas = [];
        
        // Separa os dados recebidos em arrays para o gráfico
        for(var x = 0; x < dados.length; x++) {
            legendas[x] = dados[x].curso;
            valores[x] = parseInt(dados[x].valor);
        }

        var options = {
            series: valores,
            chart: {
                width: '100%', // Responsivo
                height: 350,
                type: 'pie', // Ou 'donut' se preferir
                toolbar: {
                    show: true
                }
            },
            labels: legendas,
            // Cores personalizadas para combinar com o tema
            colors: ['#f4c30e', '#3f4e6d', '#868686', '#1d1d1d', '#E91E63', '#008FFB'], 
            legend: {
                position: 'bottom'
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };

        var chartElement = document.querySelector("#chart");
        if (chartElement) {
            var chart = new ApexCharts(chartElement, options);
            chart.render();    
        }
    }
});