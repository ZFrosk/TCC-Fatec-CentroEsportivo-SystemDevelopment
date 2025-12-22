function initMap() {
    const localizacaoCentroEsportivo = { lat: -22.286405525557267, lng: -48.53840220368726 };

    const mapa = new google.maps.Map(document.getElementById("mapa"), {
        center: localizacaoCentroEsportivo,
        zoom: 16,
    });

    const marcador = new google.maps.Marker({
        position: localizacaoCentroEsportivo,
        map: mapa,
        title: "Centro Esportivo",
    });
}

// Deixa a função acessível globalmente para o callback do Google
window.initMap = initMap;
