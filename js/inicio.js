/* ==========================================
   PÁGINA INICIAL — CARROSSEL E LINKS DOS ANÚNCIOS
   ========================================== */

const caixaAnuncio = document.getElementById("caixaAnuncio");
const linkAnuncio = document.getElementById("linkAnuncio");
const imagemAnuncio = document.getElementById("imagemAnuncio");
const btnAcaoAnuncio = document.getElementById("btnAcaoAnuncio");
const indicadoresAnuncio = document.getElementById("indicadoresAnuncio");
const btnAnterior = document.getElementById("btnAnterior");
const btnProximo = document.getElementById("btnProximo");

if (caixaAnuncio && linkAnuncio && imagemAnuncio && btnAnterior && btnProximo) {
    const urlBlack = caixaAnuncio.getAttribute("data-url-black") || "produtos.php?filtro=blackfriday";
    const urlBatom = caixaAnuncio.getAttribute("data-url-batom") || "produtos.php?busca=Batom";
    const urlPaleta = caixaAnuncio.getAttribute("data-url-paleta") || "produtos.php?busca=Paleta";
    const urlRimel = caixaAnuncio.getAttribute("data-url-rimel") || "produtos.php?busca=Rimel";
    const urlCupom = caixaAnuncio.getAttribute("data-url-cupom") || "carrinho.php";

    const anuncios = [
        {
            imagem: "imagens/anuncioBlack.jpg",
            link: urlBlack,
            texto: "Ver ofertas da Black Friday",
            alt: "Black Friday Ju'Khlo Beauty - Até 50% OFF"
        },
        {
            imagem: "imagens/anuncioBatom.jpg",
            link: urlBatom,
            texto: "Ver Batom em oferta",
            alt: "Batom Ju'Khlo Beauty em oferta"
        },
        {
            imagem: "imagens/anuncioPaleta.jpg",
            link: urlPaleta,
            texto: "Ver Paleta de Sombras",
            alt: "Paleta de Sombras Ju'Khlo Beauty em oferta"
        },
        {
            imagem: "imagens/anuncioRimel.jpg",
            link: urlRimel,
            texto: "Ver Rímel em oferta",
            alt: "Rímel Ju'Khlo Beauty em oferta"
        },
        {
            imagem: "imagens/cupom70.jpg",
            link: urlCupom,
            texto: "Usar cupom BEMVINDO70 no carrinho",
            alt: "Cupom de boas-vindas BEMVINDO70"
        },
        {
            imagem: "imagens/cupomJu.jpg",
            link: urlCupom,
            texto: "Usar cupom JU20 no carrinho",
            alt: "Cupom da Ju - JU20"
        },
        {
            imagem: "imagens/cupomKhloe.jpg",
            link: urlCupom,
            texto: "Usar cupom KHLO10 no carrinho",
            alt: "Cupom da Khlo - KHLO10"
        }
    ];

    let indiceAtual = 0;

    function renderizarIndicadores() {
        if (!indicadoresAnuncio) {
            return;
        }
        indicadoresAnuncio.innerHTML = "";

        for (let i = 0; i < anuncios.length; i++) {
            const ponto = document.createElement("button");
            ponto.setAttribute("type", "button");
            ponto.setAttribute("class", i === indiceAtual ? "ponto-anuncio ativo" : "ponto-anuncio");
            ponto.setAttribute("aria-label", "Ir para anúncio " + (i + 1));

            ponto.addEventListener("click", function() {
                indiceAtual = i;
                atualizarAnuncio();
            });

            indicadoresAnuncio.appendChild(ponto);
        }
    }

    function atualizarAnuncio() {
        const atual = anuncios[indiceAtual];
        imagemAnuncio.setAttribute("src", atual.imagem);
        imagemAnuncio.setAttribute("alt", atual.alt);
        linkAnuncio.setAttribute("href", atual.link);

        if (btnAcaoAnuncio) {
            btnAcaoAnuncio.setAttribute("href", atual.link);
            btnAcaoAnuncio.innerHTML = atual.texto;
        }

        renderizarIndicadores();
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

    atualizarAnuncio();
}
