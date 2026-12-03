/* ==========================================
   ADMINISTRAÇÃO DE PRODUTOS — INTERAÇÕES VISUAIS
   ========================================== */

let produtosAdmin = [
    { id: 1, nome: "Batom", preco: "100,00", quantidade: 10, imagem: "imagens/baton.avif" },
    { id: 2, nome: "Rímel", preco: "50,00", quantidade: 15, imagem: "imagens/rimel.webp" },
    { id: 3, nome: "Pincel", preco: "30,00", quantidade: 20, imagem: "imagens/pincelaa.webp" },
    { id: 4, nome: "Paleta 1", preco: "150,00", quantidade: 8, imagem: "imagens/paleta.png" },
    { id: 5, nome: "Esponja", preco: "50,00", quantidade: 25, imagem: "imagens/esponja.webp" },
    { id: 6, nome: "Corretivo", preco: "80,00", quantidade: 12, imagem: "imagens/corretivo.webp" },
    { id: 7, nome: "Gloss", preco: "100,00", quantidade: 18, imagem: "imagens/gloss.png" },
    { id: 8, nome: "Pó compacto", preco: "50,00", quantidade: 14, imagem: "imagens/poc.webp" },
    { id: 9, nome: "Paleta 2", preco: "200,00", quantidade: 6, imagem: "imagens/paletadesombras.png" },
    { id: 10, nome: "Base", preco: "200,00", quantidade: 9, imagem: "imagens/base.png" }
];

let proximoId = 11;

const faixaProdutos = document.getElementById("faixaProdutos");
const formAdicionar = document.getElementById("formAdicionarProduto");
const mensagemAdmin = document.getElementById("mensagemAdmin");

function renderizarFaixa() {
    faixaProdutos.innerHTML = "";

    if (produtosAdmin.length === 0) {
        faixaProdutos.innerHTML = '<p class="faixa-vazia">Nenhum produto cadastrado na visualização atual.</p>';
        return;
    }

    for (let i = 0; i < produtosAdmin.length; i++) {
        const produto = produtosAdmin[i];

        const card = document.createElement("div");
        card.className = "card-admin";
        card.title = produto.nome + " - R$ " + produto.preco;

        const img = document.createElement("img");
        img.src = produto.imagem;
        img.alt = produto.nome;
        img.className = "img-card-admin";

        const btnExcluir = document.createElement("button");
        btnExcluir.type = "button";
        btnExcluir.className = "btn-excluir-card";
        btnExcluir.innerHTML = "excluir";

        btnExcluir.addEventListener("click", function() {
            removerProdutoVisual(produto.id);
        });

        card.appendChild(img);
        card.appendChild(btnExcluir);
        faixaProdutos.appendChild(card);
    }
}

function removerProdutoVisual(id) {
    const novaLista = [];

    for (let i = 0; i < produtosAdmin.length; i++) {
        if (produtosAdmin[i].id !== id) {
            novaLista.push(produtosAdmin[i]);
        }
    }

    produtosAdmin = novaLista;
    mensagemAdmin.innerHTML = "Produto removido da visualização demonstrativa.";
    renderizarFaixa();
}

/* Rolagem horizontal com a rodinha do mouse somente na faixa */
faixaProdutos.addEventListener("wheel", function(event) {
    event.preventDefault();
    faixaProdutos.scrollLeft = faixaProdutos.scrollLeft + event.deltaY;
});

/* Botão POSTAR */
formAdicionar.addEventListener("submit", function(event) {
    event.preventDefault();

    const nome = document.getElementById("novoNome").value;
    const preco = document.getElementById("novoPreco").value;
    const quantidade = document.getElementById("novaQuantidade").value;
    let imagem = document.getElementById("novaImagem").value;

    if (imagem === "") {
        imagem = "imagens/baton.avif";
    } else if (imagem.indexOf("imagens/") === -1) {
        imagem = "imagens/" + imagem;
    }

    produtosAdmin.push({
        id: proximoId,
        nome: nome,
        preco: preco,
        quantidade: quantidade,
        imagem: imagem
    });

    proximoId = proximoId + 1;
    renderizarFaixa();
    faixaProdutos.scrollLeft = faixaProdutos.scrollWidth;

    mensagemAdmin.innerHTML = 'Produto "' + nome + '" adicionado à visualização demonstrativa!';
    formAdicionar.reset();
});

renderizarFaixa();
