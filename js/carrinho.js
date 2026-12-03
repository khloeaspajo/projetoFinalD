/* ==========================================
   CARRINHO DE COMPRAS — INTERAÇÕES VISUAIS
   ========================================== */

let produtosCarrinho = [
    {
        id: 1,
        nome: "BATOM",
        imagem: "imagens/baton.avif",
        preco: 100.00,
        quantidade: 1,
        selecionado: true
    },
    {
        id: 2,
        nome: "RÍMEL",
        imagem: "imagens/rimel.webp",
        preco: 50.00,
        quantidade: 1,
        selecionado: true
    }
];

const listaProdutos = document.getElementById("listaProdutosCarrinho");
const inputCupom = document.getElementById("inputCupom");
const statusCupom = document.getElementById("statusCupom");

const valorSubtotal = document.getElementById("valorSubtotal");
const valorDesconto = document.getElementById("valorDesconto");
const valorCupom = document.getElementById("valorCupom");
const valorFrete = document.getElementById("valorFrete");
const valorTotal = document.getElementById("valorTotal");

const btnFinalizar = document.getElementById("btnFinalizar");
const btnCancelar = document.getElementById("btnCancelar");
const btnLixeira = document.getElementById("btnLixeira");

const modalPedido = document.getElementById("modalPedido");
const textoModalPedido = document.getElementById("textoModalPedido");
const btnFecharModalPedido = document.getElementById("btnFecharModalPedido");

const modalLixeira = document.getElementById("modalLixeira");
const btnConfirmarLixeira = document.getElementById("btnConfirmarLixeira");
const btnCancelarLixeira = document.getElementById("btnCancelarLixeira");

function formatarMoeda(valor) {
    if (valor <= 0) {
        return "R$ 00,00";
    }
    return "R$ " + valor.toFixed(2).replace(".", ",");
}

function atualizarResumo() {
    let subtotal = 0;

    for (let i = 0; i < produtosCarrinho.length; i++) {
        if (produtosCarrinho[i].selecionado) {
            subtotal = subtotal + (produtosCarrinho[i].preco * produtosCarrinho[i].quantidade);
        }
    }

    let desconto = 0;
    let frete = 0;
    let descontoCupom = 0;
    const codigo = inputCupom.value.toUpperCase();

    if (subtotal > 0) {
        if (codigo === "JU20") {
            descontoCupom = 20.00;
            statusCupom.innerHTML = "Cupom JU20 aplicado (- R$ 20,00)";
        } else if (codigo === "KHLO10") {
            descontoCupom = 10.00;
            statusCupom.innerHTML = "Cupom KHLO10 aplicado (- R$ 10,00)";
        } else if (codigo === "BEMVINDO70") {
            descontoCupom = subtotal * 0.70;
            statusCupom.innerHTML = "Cupom BEMVINDO70 aplicado (- 70%)";
        } else {
            statusCupom.innerHTML = "";
        }
    } else {
        statusCupom.innerHTML = "";
    }

    let total = subtotal - desconto - descontoCupom + frete;
    if (total < 0) {
        total = 0;
    }

    valorSubtotal.innerHTML = formatarMoeda(subtotal);
    valorDesconto.innerHTML = formatarMoeda(desconto);
    valorCupom.innerHTML = formatarMoeda(descontoCupom);
    valorFrete.innerHTML = formatarMoeda(frete);
    valorTotal.innerHTML = formatarMoeda(total);
}

function renderizarProdutos() {
    listaProdutos.innerHTML = "";

    if (produtosCarrinho.length === 0) {
        listaProdutos.innerHTML = '<p class="carrinho-vazio">Nenhum produto no carrinho.</p>';
        atualizarResumo();
        return;
    }

    for (let i = 0; i < produtosCarrinho.length; i++) {
        const item = produtosCarrinho[i];

        const divItem = document.createElement("div");
        divItem.className = "item-produto";

        const btnSelecao = document.createElement("button");
        btnSelecao.type = "button";
        btnSelecao.className = item.selecionado ? "bolinha-selecao selecionado" : "bolinha-selecao";
        btnSelecao.addEventListener("click", function() {
            item.selecionado = !item.selecionado;
            renderizarProdutos();
        });

        const imgProduto = document.createElement("img");
        imgProduto.src = item.imagem;
        imgProduto.alt = item.nome;
        imgProduto.className = "foto-produto";

        const divInfo = document.createElement("div");
        divInfo.className = "info-produto";

        const tituloNome = document.createElement("h2");
        tituloNome.className = "nome-produto";
        tituloNome.innerHTML = item.nome;

        const textoQnt = document.createElement("p");
        textoQnt.className = "texto-qnt";
        textoQnt.innerHTML = "Qnt:" + item.quantidade;

        const divControle = document.createElement("div");
        divControle.className = "controle-quantidade";

        const florEsquerda = document.createElement("span");
        florEsquerda.className = "detalhe-pilula";
        florEsquerda.innerHTML = "&#10045;";

        const btnDiminuir = document.createElement("button");
        btnDiminuir.type = "button";
        btnDiminuir.className = "btn-qnt";
        btnDiminuir.innerHTML = "-";
        btnDiminuir.addEventListener("click", function() {
            if (item.quantidade > 1) {
                item.quantidade = item.quantidade - 1;
                renderizarProdutos();
            }
        });

        const spanNumero = document.createElement("span");
        spanNumero.className = "numero-qnt";
        spanNumero.innerHTML = item.quantidade;

        const btnAumentar = document.createElement("button");
        btnAumentar.type = "button";
        btnAumentar.className = "btn-qnt";
        btnAumentar.innerHTML = "+";
        btnAumentar.addEventListener("click", function() {
            item.quantidade = item.quantidade + 1;
            renderizarProdutos();
        });

        const florDireita = document.createElement("span");
        florDireita.className = "detalhe-pilula";
        florDireita.innerHTML = "&#10045;";

        divControle.appendChild(florEsquerda);
        divControle.appendChild(btnDiminuir);
        divControle.appendChild(spanNumero);
        divControle.appendChild(btnAumentar);
        divControle.appendChild(florDireita);

        divInfo.appendChild(tituloNome);
        divInfo.appendChild(textoQnt);
        divInfo.appendChild(divControle);

        divItem.appendChild(btnSelecao);
        divItem.appendChild(imgProduto);
        divItem.appendChild(divInfo);

        listaProdutos.appendChild(divItem);
    }

    atualizarResumo();
}

inputCupom.addEventListener("keyup", function() {
    atualizarResumo();
});

btnFinalizar.addEventListener("click", function() {
    let temSelecionado = false;

    for (let i = 0; i < produtosCarrinho.length; i++) {
        if (produtosCarrinho[i].selecionado) {
            temSelecionado = true;
        }
    }

    if (!temSelecionado) {
        alert("Selecione pelo menos um produto antes de finalizar.");
        return;
    }

    const numeroPedido = Math.floor(100000 + Math.random() * 900000);
    textoModalPedido.innerHTML = "Pedido número " + numeroPedido + " efetuado com sucesso!";
    modalPedido.style.display = "flex";
});

btnFecharModalPedido.addEventListener("click", function() {
    modalPedido.style.display = "none";
});

btnCancelar.addEventListener("click", function() {
    for (let i = 0; i < produtosCarrinho.length; i++) {
        produtosCarrinho[i].selecionado = false;
    }
    renderizarProdutos();
});

btnLixeira.addEventListener("click", function() {
    if (produtosCarrinho.length === 0) {
        return;
    }
    modalLixeira.style.display = "flex";
});

btnConfirmarLixeira.addEventListener("click", function() {
    produtosCarrinho = [];
    modalLixeira.style.display = "none";
    renderizarProdutos();
});

btnCancelarLixeira.addEventListener("click", function() {
    modalLixeira.style.display = "none";
});

renderizarProdutos();
