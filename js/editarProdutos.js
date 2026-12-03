/* ==========================================
   EDITAR PRODUTOS — INTERAÇÕES VISUAIS
   ========================================== */

let produtosParaEditar = [
    { id: 1, nome: "BATOM KHLO BEAUTY", preco: "R$ 100,00", imagem: "imagens/baton.avif", quantidade: 2 },
    { id: 2, nome: "RÍMEL KHLO BEAUTY", preco: "R$ 50,00", imagem: "imagens/rimel.webp", quantidade: 2 },
    { id: 3, nome: "PINCEL KHLO BEAUTY", preco: "R$ 30,00", imagem: "imagens/pincelaa.webp", quantidade: 5 },
    { id: 4, nome: "PALETA 1 KHLO BEAUTY", preco: "R$ 150,00", imagem: "imagens/paleta.png", quantidade: 4 },
    { id: 5, nome: "CORRETIVO KHLO BEAUTY", preco: "R$ 80,00", imagem: "imagens/corretivo.webp", quantidade: 6 },
    { id: 6, nome: "ESPONJA KHLO BEAUTY", preco: "R$ 50,00", imagem: "imagens/esponja.webp", quantidade: 8 },
    { id: 7, nome: "PÓ COMPACTO KHLO BEAUTY", preco: "R$ 50,00", imagem: "imagens/poc.webp", quantidade: 5 },
    { id: 8, nome: "GLOSS KHLO BEAUTY", preco: "R$ 100,00", imagem: "imagens/gloss.png", quantidade: 7 },
    { id: 9, nome: "PALETA 2 KHLO BEAUTY", preco: "R$ 200,00", imagem: "imagens/paletadesombras.png", quantidade: 3 },
    { id: 10, nome: "BASE KHLO BEAUTY", preco: "R$ 200,00", imagem: "imagens/base.png", quantidade: 4 }
];

const listaEditar = document.getElementById("listaEditarProdutos");

function renderizarProdutosEditar() {
    listaEditar.innerHTML = "";

    if (produtosParaEditar.length === 0) {
        listaEditar.innerHTML = '<p class="lista-vazia">Nenhum produto restante na visualização atual.</p>';
        return;
    }

    for (let i = 0; i < produtosParaEditar.length; i++) {
        const produto = produtosParaEditar[i];

        const card = document.createElement("div");
        card.className = "card-editar-produto";

        const caixaImg = document.createElement("div");
        caixaImg.className = "caixa-img-editar";

        const img = document.createElement("img");
        img.src = produto.imagem;
        img.alt = produto.nome;
        img.className = "img-editar";
        caixaImg.appendChild(img);

        const areaCampos = document.createElement("div");
        areaCampos.className = "area-campos-editar";

        const topoCampos = document.createElement("div");
        topoCampos.className = "topo-campos";

        const listaInputs = document.createElement("div");
        listaInputs.className = "lista-inputs";

        const inputNome = document.createElement("input");
        inputNome.type = "text";
        inputNome.className = "campo-editar";
        inputNome.value = produto.nome;

        const inputPreco = document.createElement("input");
        inputPreco.type = "text";
        inputPreco.className = "campo-editar";
        inputPreco.value = produto.preco;

        const inputImagem = document.createElement("input");
        inputImagem.type = "text";
        inputImagem.className = "campo-editar";
        inputImagem.value = produto.imagem;

        listaInputs.appendChild(inputNome);
        listaInputs.appendChild(inputPreco);
        listaInputs.appendChild(inputImagem);

        const caixaQuant = document.createElement("div");
        caixaQuant.className = "caixa-quant";

        const labelQuant = document.createElement("span");
        labelQuant.className = "label-quant";
        labelQuant.innerHTML = "QUANT:";

        const inputQuant = document.createElement("input");
        inputQuant.type = "number";
        inputQuant.min = "0";
        inputQuant.className = "input-quant";
        inputQuant.value = produto.quantidade;

        caixaQuant.appendChild(labelQuant);
        caixaQuant.appendChild(inputQuant);

        topoCampos.appendChild(listaInputs);
        topoCampos.appendChild(caixaQuant);

        const divBotoes = document.createElement("div");
        divBotoes.className = "botoes-editar";

        const btnExcluir = document.createElement("button");
        btnExcluir.type = "button";
        btnExcluir.className = "btn-excluir-item";
        btnExcluir.innerHTML = "EXCLUIR";

        const btnSalvar = document.createElement("button");
        btnSalvar.type = "button";
        btnSalvar.className = "btn-salvar-item";
        btnSalvar.innerHTML = "SALVAR";

        const msgSalvar = document.createElement("p");
        msgSalvar.className = "mensagem-salvar";

        btnExcluir.addEventListener("click", function() {
            excluirProdutoVisual(produto.id);
        });

        btnSalvar.addEventListener("click", function() {
            produto.nome = inputNome.value;
            produto.preco = inputPreco.value;
            produto.quantidade = Number(inputQuant.value);

            let caminhoImg = inputImagem.value;
            if (caminhoImg !== "" && caminhoImg.indexOf("imagens/") === -1) {
                caminhoImg = "imagens/" + caminhoImg;
                inputImagem.value = caminhoImg;
            }

            if (caminhoImg !== "") {
                produto.imagem = caminhoImg;
                img.src = produto.imagem;
            }

            img.alt = produto.nome;
            msgSalvar.innerHTML = 'Alterações de "' + produto.nome + '" salvas demonstrativamente!';
        });

        divBotoes.appendChild(btnExcluir);
        divBotoes.appendChild(btnSalvar);

        areaCampos.appendChild(topoCampos);
        areaCampos.appendChild(divBotoes);
        areaCampos.appendChild(msgSalvar);

        card.appendChild(caixaImg);
        card.appendChild(areaCampos);

        listaEditar.appendChild(card);
    }
}

function excluirProdutoVisual(id) {
    const novaLista = [];

    for (let i = 0; i < produtosParaEditar.length; i++) {
        if (produtosParaEditar[i].id !== id) {
            novaLista.push(produtosParaEditar[i]);
        }
    }

    produtosParaEditar = novaLista;
    renderizarProdutosEditar();
}

renderizarProdutosEditar();
