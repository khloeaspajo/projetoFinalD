/* ==========================================
   CARRINHO DE COMPRAS — INTERAÇÕES NO NAVEGADOR
   (Integrado ao carrinho.php e banco MySQL)
   ========================================== */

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

const formFinalizarPedido = document.getElementById("formFinalizarPedido");
const inputSelecionados = document.getElementById("inputSelecionados");
const inputCupomEnvio = document.getElementById("inputCupomEnvio");

const modalPedido = document.getElementById("modalPedido");
const btnFecharModalPedido = document.getElementById("btnFecharModalPedido");

const modalLixeira = document.getElementById("modalLixeira");
const btnCancelarLixeira = document.getElementById("btnCancelarLixeira");

function formatarMoeda(valor) {
    if (valor <= 0) {
        return "R$ 00,00";
    }
    return "R$ " + valor.toFixed(2).replace(".", ",");
}

function atualizarResumo() {
    const itens = document.querySelectorAll(".item-produto");
    let subtotal = 0;
    let desconto = 0;

    for (let i = 0; i < itens.length; i++) {
        const bolinha = itens[i].querySelector(".bolinha-selecao");
        if (bolinha && bolinha.classList.contains("selecionado")) {
            const preco = parseFloat(itens[i].getAttribute("data-preco")) || 0;
            const descPercent = parseFloat(itens[i].getAttribute("data-desconto")) || 0;
            const quantidade = parseInt(itens[i].getAttribute("data-quantidade"), 10) || 0;
            const valorBruto = preco * quantidade;
            subtotal = subtotal + valorBruto;
            if (descPercent > 0) {
                desconto = desconto + (valorBruto * descPercent / 100);
            }
        }
    }

    let frete = 0;
    let descontoCupom = 0;
    const subtotalComDesconto = subtotal - desconto;
    const codigo = inputCupom ? inputCupom.value.trim().toUpperCase() : "";

    if (subtotalComDesconto > 0) {
        if (codigo === "JU20") {
            descontoCupom = 20.00;
            statusCupom.innerHTML = "Cupom JU20 aplicado (- R$ 20,00)";
        } else if (codigo === "KHLO10") {
            descontoCupom = 10.00;
            statusCupom.innerHTML = "Cupom KHLO10 aplicado (- R$ 10,00)";
        } else if (codigo === "BEMVINDO70") {
            descontoCupom = subtotalComDesconto * 0.70;
            statusCupom.innerHTML = "Cupom BEMVINDO70 aplicado (- 70%)";
        } else {
            statusCupom.innerHTML = "";
        }
    } else {
        statusCupom.innerHTML = "";
    }

    let total = subtotalComDesconto - descontoCupom + frete;
    if (total < 0) {
        total = 0;
    }

    valorSubtotal.innerHTML = formatarMoeda(subtotal);
    valorDesconto.innerHTML = formatarMoeda(desconto);
    valorCupom.innerHTML = formatarMoeda(descontoCupom);
    valorFrete.innerHTML = formatarMoeda(frete);
    valorTotal.innerHTML = formatarMoeda(total);
}

/* Seleção individual de cada item */
const botoesSelecao = document.querySelectorAll(".bolinha-selecao");
for (let i = 0; i < botoesSelecao.length; i++) {
    botoesSelecao[i].addEventListener("click", function() {
        this.classList.toggle("selecionado");
        atualizarResumo();
    });
}

/* Atualização do cupom ao digitar */
if (inputCupom) {
    inputCupom.addEventListener("keyup", function() {
        atualizarResumo();
    });
}

/* Enviar pedido finalizado ao PHP */
if (btnFinalizar) {
    btnFinalizar.addEventListener("click", function() {
        const itens = document.querySelectorAll(".item-produto");
        const idsSelecionados = [];

        for (let i = 0; i < itens.length; i++) {
            const bolinha = itens[i].querySelector(".bolinha-selecao");
            if (bolinha && bolinha.classList.contains("selecionado")) {
                idsSelecionados.push(itens[i].getAttribute("data-id"));
            }
        }

        if (idsSelecionados.length === 0) {
            alert("Selecione pelo menos um produto antes de finalizar.");
            return;
        }

        inputSelecionados.value = idsSelecionados.join(",");
        inputCupomEnvio.value = inputCupom.value.trim().toUpperCase();
        formFinalizarPedido.submit();
    });
}

/* Desmarcar todos os itens no botão CANCELAR */
if (btnCancelar) {
    btnCancelar.addEventListener("click", function() {
        const bolinhas = document.querySelectorAll(".bolinha-selecao");
        for (let i = 0; i < bolinhas.length; i++) {
            bolinhas[i].classList.remove("selecionado");
        }
        atualizarResumo();
    });
}

/* Fechar modal de pedido concluído */
if (btnFecharModalPedido) {
    btnFecharModalPedido.addEventListener("click", function() {
        modalPedido.style.display = "none";
    });
}

/* Modal da lixeira */
if (btnLixeira) {
    btnLixeira.addEventListener("click", function() {
        const itens = document.querySelectorAll(".item-produto");
        if (itens.length === 0) {
            return;
        }
        modalLixeira.style.display = "flex";
    });
}

if (btnCancelarLixeira) {
    btnCancelarLixeira.addEventListener("click", function() {
        modalLixeira.style.display = "none";
    });
}

atualizarResumo();
