/* ==========================================
   DETALHES DO PRODUTO — EXIBIÇÃO DEMONSTRATIVA
   ========================================== */

const catalogoProdutos = {
    batom: {
        nome: "Batom Ju'Khlo Beauty Super",
        imagem: "imagens/baton.avif",
        desconto: "-10%",
        precoAtual: "R$ 59,90",
        precoOriginal: "R$ 66,90",
        parcelamento: "Em até 12x de R$ 5,53 com juros<br>(total parcelado R$ 66,44)",
        avaliacoes: [
            {
                nome: "Claudia",
                estrelas: 5,
                comentario: "O batom é original e tem a qualidade que eu já conhecia. Recomendo."
            },
            {
                nome: "Mariana",
                estrelas: 3,
                comentario: "A cor é diferente do anúncio."
            }
        ]
    },
    rimel: {
        nome: "Rímel Ju'Khlo Beauty Volume",
        imagem: "imagens/rimel.webp",
        desconto: "-15%",
        precoAtual: "R$ 42,50",
        precoOriginal: "R$ 50,00",
        parcelamento: "Em até 6x de R$ 7,08 sem juros<br>(total parcelado R$ 42,50)",
        avaliacoes: [
            {
                nome: "Beatriz",
                estrelas: 5,
                comentario: "Alonga muito os cílios e não borra durante o dia."
            },
            {
                nome: "Larissa",
                estrelas: 4,
                comentario: "Gostei bastante, seca rápido e tem boa fixação."
            }
        ]
    },
    pincel: {
        nome: "Pincel Ju'Khlo Beauty Macio",
        imagem: "imagens/pincelaa.webp",
        desconto: "-10%",
        precoAtual: "R$ 27,00",
        precoOriginal: "R$ 30,00",
        parcelamento: "Em até 3x de R$ 9,00 sem juros<br>(total parcelado R$ 27,00)",
        avaliacoes: [
            {
                nome: "Camila",
                estrelas: 5,
                comentario: "Cerdas super macias, esfuma muito bem o pó e o blush."
            },
            {
                nome: "Fernanda",
                estrelas: 4,
                comentario: "Ótimo custo-benefício, chegou bem embalado."
            }
        ]
    },
    paleta1: {
        nome: "Paleta 1 Ju'Khlo Beauty Rosé",
        imagem: "imagens/paleta.png",
        desconto: "-10%",
        precoAtual: "R$ 135,00",
        precoOriginal: "R$ 150,00",
        parcelamento: "Em até 12x de R$ 12,48 com juros<br>(total parcelado R$ 149,76)",
        avaliacoes: [
            {
                nome: "Juliana",
                estrelas: 5,
                comentario: "Cores lindas e muito pigmentadas, uso todos os dias!"
            },
            {
                nome: "Amanda",
                estrelas: 4,
                comentario: "A embalagem com espelho é muito prática para levar na bolsa."
            }
        ]
    },
    corretivo: {
        nome: "Corretivo Ju'Khlo Beauty Alta Cobertura",
        imagem: "imagens/corretivo.webp",
        desconto: "-10%",
        precoAtual: "R$ 72,00",
        precoOriginal: "R$ 80,00",
        parcelamento: "Em até 6x de R$ 12,00 sem juros<br>(total parcelado R$ 72,00)",
        avaliacoes: [
            {
                nome: "Rafaela",
                estrelas: 5,
                comentario: "Cobre bem as olheiras sem acumular nas linhas."
            },
            {
                nome: "Bianca",
                estrelas: 4,
                comentario: "Textura leve e fácil de espalhar com a esponja."
            }
        ]
    },
    esponja: {
        nome: "Esponja Ju'Khlo Beauty Soft",
        imagem: "imagens/esponja.webp",
        desconto: "-10%",
        precoAtual: "R$ 45,00",
        precoOriginal: "R$ 50,00",
        parcelamento: "Em até 3x de R$ 15,00 sem juros<br>(total parcelado R$ 45,00)",
        avaliacoes: [
            {
                nome: "Letícia",
                estrelas: 5,
                comentario: "Fica bem fofinha quando umedecida e deixa a base uniforme."
            },
            {
                nome: "Sofia",
                estrelas: 4,
                comentario: "Muito boa e fácil de lavar depois do uso."
            }
        ]
    },
    "po-compacto": {
        nome: "Pó Compacto Ju'Khlo Beauty Matte",
        imagem: "imagens/poc.webp",
        desconto: "-10%",
        precoAtual: "R$ 45,00",
        precoOriginal: "R$ 50,00",
        parcelamento: "Em até 3x de R$ 15,00 sem juros<br>(total parcelado R$ 45,00)",
        avaliacoes: [
            {
                nome: "Gabriela",
                estrelas: 5,
                comentario: "Controla bem o brilho da pele e o acabamento é bem fininho."
            },
            {
                nome: "Bruna",
                estrelas: 4,
                comentario: "A embalagem lilás é linda e o pó tem ótima duração."
            }
        ]
    },
    gloss: {
        nome: "Gloss Ju'Khlo Beauty Brilho Intenso",
        imagem: "imagens/gloss.png",
        desconto: "-10%",
        precoAtual: "R$ 90,00",
        precoOriginal: "R$ 100,00",
        parcelamento: "Em até 6x de R$ 15,00 sem juros<br>(total parcelado R$ 90,00)",
        avaliacoes: [
            {
                nome: "Isabela",
                estrelas: 5,
                comentario: "Brilho incrível e não deixa os lábios grudentos."
            },
            {
                nome: "Carolina",
                estrelas: 5,
                comentario: "Cheirinho maravilhoso e hidrata muito bem!"
            }
        ]
    },
    paleta2: {
        nome: "Paleta 2 Ju'Khlo Beauty Color",
        imagem: "imagens/paletadesombras.png",
        desconto: "-10%",
        precoAtual: "R$ 180,00",
        precoOriginal: "R$ 200,00",
        parcelamento: "Em até 12x de R$ 16,64 com juros<br>(total parcelado R$ 199,68)",
        avaliacoes: [
            {
                nome: "Natália",
                estrelas: 5,
                comentario: "Os tons brilhantes são perfeitos para maquiagem de festa!"
            },
            {
                nome: "Vitória",
                estrelas: 4,
                comentario: "Pigmentação excelente e ainda acompanha pincel."
            }
        ]
    },
    base: {
        nome: "Base Ju'Khlo Beauty Matte Oil Free",
        imagem: "imagens/base.png",
        desconto: "-10%",
        precoAtual: "R$ 180,00",
        precoOriginal: "R$ 200,00",
        parcelamento: "Em até 12x de R$ 16,64 com juros<br>(total parcelado R$ 199,68)",
        avaliacoes: [
            {
                nome: "Patrícia",
                estrelas: 5,
                comentario: "Deixa a pele aveludada e dura o dia inteiro."
            },
            {
                nome: "Helena",
                estrelas: 4,
                comentario: "Boa cobertura sem pesar no rosto."
            }
        ]
    }
};

/* Identifica qual produto foi clicado na página de catálogo */
const idProduto = window.location.search.replace("?id=", "");
const produtoAtual = catalogoProdutos[idProduto] || catalogoProdutos.batom;

/* Preenche os dados do produto no HTML */
document.title = "Ju'Khlo Beauty - " + produtoAtual.nome;
document.getElementById("fotoProduto").src = produtoAtual.imagem;
document.getElementById("fotoProduto").alt = produtoAtual.nome;
document.getElementById("nomeProduto").innerHTML = produtoAtual.nome;
document.getElementById("precoAtual").innerHTML = produtoAtual.precoAtual;
document.getElementById("parcelamentoProduto").innerHTML = produtoAtual.parcelamento;

const descontoElemento = document.getElementById("descontoProduto");
const linhaOriginal = document.getElementById("linhaPrecoOriginal");
const precoOriginalElemento = document.getElementById("precoOriginal");

if (produtoAtual.desconto !== "") {
    descontoElemento.innerHTML = produtoAtual.desconto;
} else {
    descontoElemento.style.display = "none";
}

if (produtoAtual.precoOriginal !== "") {
    precoOriginalElemento.innerHTML = produtoAtual.precoOriginal;
} else {
    linhaOriginal.style.display = "none";
}

/* Cria as duas avaliações demonstrativas */
function criarEstrelas(quantidade) {
    let texto = "";
    for (let i = 0; i < quantidade; i++) {
        texto = texto + "&#9733;";
    }
    return texto;
}

const listaAvaliacoes = document.getElementById("listaAvaliacoes");
listaAvaliacoes.innerHTML = "";

for (let i = 0; i < produtoAtual.avaliacoes.length && i < 2; i++) {
    const avaliacao = produtoAtual.avaliacoes[i];

    const divItem = document.createElement("div");
    divItem.className = "item-avaliacao";

    const imgUsuario = document.createElement("img");
    imgUsuario.src = "imagens/perfil.png";
    imgUsuario.alt = avaliacao.nome;
    imgUsuario.className = "icone-usuario";

    const divConteudo = document.createElement("div");
    divConteudo.className = "conteudo-avaliacao";

    const nomePessoa = document.createElement("h3");
    nomePessoa.className = "nome-avaliador";
    nomePessoa.innerHTML = avaliacao.nome;

    const divLinha = document.createElement("div");
    divLinha.className = "linha-comentario";

    const spanEstrelas = document.createElement("span");
    spanEstrelas.className = "estrelas";
    spanEstrelas.innerHTML = criarEstrelas(avaliacao.estrelas);

    const pComentario = document.createElement("p");
    pComentario.className = "texto-comentario";
    pComentario.innerHTML = '"' + avaliacao.comentario + '"';

    divLinha.appendChild(spanEstrelas);
    divLinha.appendChild(pComentario);

    divConteudo.appendChild(nomePessoa);
    divConteudo.appendChild(divLinha);

    divItem.appendChild(imgUsuario);
    divItem.appendChild(divConteudo);

    listaAvaliacoes.appendChild(divItem);
}

/* Botão demonstrativo de adicionar ao carrinho */
let quantidadeAdicionada = 0;

const btnAdicionar = document.getElementById("btnAdicionarCarrinho");
const qtdAdicionadaSpan = document.getElementById("qtdAdicionada");
const mensagemAdicionado = document.getElementById("mensagemAdicionado");

btnAdicionar.addEventListener("click", function() {
    quantidadeAdicionada = quantidadeAdicionada + 1;
    qtdAdicionadaSpan.innerHTML = quantidadeAdicionada;

    if (quantidadeAdicionada === 1) {
        mensagemAdicionado.innerHTML = "Produto adicionado ao carrinho! (1 unidade)";
    } else {
        mensagemAdicionado.innerHTML = "Produto adicionado ao carrinho! (" + quantidadeAdicionada + " unidades)";
    }
});
