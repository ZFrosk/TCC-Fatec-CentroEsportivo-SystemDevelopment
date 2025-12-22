// Adiciona o comportamento de aparecer após o scroll
window.addEventListener("scroll", function() {
    const button = document.querySelector(".whatsapp-button"); // Seleciona o botão do script externo
    if (button) {
        if (window.scrollY > 100) {  // Muda 100 para a altura que deseja que o botão apareça
            button.style.display = "block";
        } 
        else {
            button.style.display = "none";
        }
    }
});