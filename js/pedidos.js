/* ==========================================
   MEUS PEDIDOS — INTERAÇÕES VISUAIS
   ========================================== */

let listaDePedidos = [
    {
        numero: "1048291",
        nome: "BATOM KHLO BEAUTY",
        preco: "R$ 100,00",
        data: "11/12/2026",
        imagem: "imagens/baton.avif"
    },
    {
        numero: "1048292",
        nome: "RÍMEL KHLO BEAUTY",
        preco: "R$ 50,00",
        data: "11/12/2026",
        imagem: "imagens/rimel.webp"
    },
    {
        numero: "1048293",
        nome: "PALETA 1 KHLO BEAUTY",
        preco: "R$ 150,00",
        data: "12/12/2026",
        imagem: "imagens/paleta.png"
    },
    {
        numero: "1048294",
        nome: "GLOSS KHLO BEAUTY",
        preco: "R$ 100,00",
        data: "14/12/2026",
        imagem: "imagens/gloss.png"
    }
];

const containerPedidos = document.getElementById("listaPedidos");

function renderizarPedidos() {
    containerPedidos.innerHTML = "";

    if (listaDePedidos.length === 0) {
        containerPedidos.innerHTML = '<p class="pedidos-vazios">Você não possui pedidos ativos na visualização atual.</p>';
        return;
    }

    for (let i = 0; i < listaDePedidos.length; i++) {
        const pedido = listaDePedidos[i];

        const card = document.createElement("div");
        card.className = "card-pedido";

        const caixaImg = document.createElement("div");
        caixaImg.className = "caixa-img-pedido";

        const img = document.createElement("img");
        img.src = pedido.imagem;
        img.alt = pedido.nome;
        img.className = "img-pedido";
        caixaImg.appendChild(img);

        const areaInfo = document.createElement("div");
        areaInfo.className = "area-info-pedido";

        const topoPedido = document.createElement("div");
        topoPedido.className = "topo-pedido";

        const listaDados = document.createElement("div");
        listaDados.className = "lista-dados-pedido";

        const dadoNome = document.createElement("p");
        dadoNome.className = "dado-pedido";
        dadoNome.innerHTML = pedido.nome;

        const dadoPreco = document.createElement("p");
        dadoPreco.className = "dado-pedido";
        dadoPreco.innerHTML = pedido.preco;

        const dadoData = document.createElement("p");
        dadoData.className = "dado-pedido";
        dadoData.innerHTML = pedido.data;

        listaDados.appendChild(dadoNome);
        listaDados.appendChild(dadoPreco);
        listaDados.appendChild(dadoData);

        const numeroPedido = document.createElement("p");
        numeroPedido.className = "numero-pedido";
        numeroPedido.innerHTML = "PEDIDO: " + pedido.numero;

        topoPedido.appendChild(listaDados);
        topoPedido.appendChild(numeroPedido);

        const areaBotao = document.createElement("div");
        areaBotao.className = "area-botao-cancelar";

        const btnCancelar = document.createElement("button");
        btnCancelar.type = "button";
        btnCancelar.className = "btn-cancelar-pedido";
        btnCancelar.innerHTML = "CANCELAR";

        btnCancelar.addEventListener("click", function() {
            cancelarPedidoVisual(pedido.numero);
        });

        areaBotao.appendChild(btnCancelar);

        areaInfo.appendChild(topoPedido);
        areaInfo.appendChild(areaBotao);

        card.appendChild(caixaImg);
        card.appendChild(areaInfo);

        containerPedidos.appendChild(card);
    }
}

function cancelarPedidoVisual(numero) {
    const confirmou = confirm("Deseja cancelar o pedido " + numero + "?");

    if (!confirmou) {
        return;
    }

    const novaLista = [];

    for (let i = 0; i < listaDePedidos.length; i++) {
        if (listaDePedidos[i].numero !== numero) {
            novaLista.push(listaDePedidos[i]);
        }
    }

    listaDePedidos = novaLista;
    renderizarPedidos();
}

renderizarPedidos();
