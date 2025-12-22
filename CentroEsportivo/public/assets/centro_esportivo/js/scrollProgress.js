document.addEventListener("DOMContentLoaded", function() {
    
    // 1. Cria a barra via JavaScript (para não poluir o HTML de todas as páginas manualmente)
    const progressBarContainer = document.createElement("div");
    progressBarContainer.className = "progress-container";
    
    const progressBar = document.createElement("div");
    progressBar.className = "progress-bar";
    progressBar.id = "myBar";
    
    progressBarContainer.appendChild(progressBar);
    document.body.prepend(progressBarContainer); // Adiciona no topo do body

    // 2. Função que calcula o scroll
    window.onscroll = function() {
        myFunction();
    };

    function myFunction() {
        var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        var scrolled = (winScroll / height) * 100;
        
        document.getElementById("myBar").style.width = scrolled + "%";
    }
});