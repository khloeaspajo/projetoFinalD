/* ==========================================
   PÁGINA INICIAL — TROCA MANUAL DE ANÚNCIOS
   ========================================== */

const anuncios = [
    "imagens/anuncioBlack.jpg",
    "imagens/anuncioBatom.jpg",
    "imagens/anuncioPaleta.jpg",
    "imagens/anuncioRimel.jpg",
    "imagens/cupom70.jpg",
    "imagens/cupomJu.jpg",
    "imagens/cupomKhloe.jpg"
];

let indiceAtual = 0;

const imagemAnuncio = document.getElementById("imagemAnuncio");
const btnAnterior = document.getElementById("btnAnterior");
const btnProximo = document.getElementById("btnProximo");

function atualizarAnuncio() {
    imagemAnuncio.src = anuncios[indiceAtual];
}

btnAnterior.addEventListener("click", function() {
    indiceAtual = indiceAtual - 1;

    if (indiceAtual < 0) {
        indiceAtual = anuncios.length - 1;
    }

    atualizarAnuncio();
});

btnProximo.addEventListener("click", function() {
    indiceAtual = indiceAtual + 1;

    if (indiceAtual >= anuncios.length) {
        indiceAtual = 0;
    }

    atualizarAnuncio();
});
