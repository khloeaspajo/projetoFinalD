/* ==========================================
   ADMINISTRAÇÃO DE PRODUTOS — INTERAÇÕES DOM
   (Integrado ao admin.php, editarProdutos.php e MySQL)
   ========================================== */

const faixaProdutos = document.getElementById("faixaProdutos");

/* Rolagem horizontal com a rodinha do mouse somente na faixa */
if (faixaProdutos) {
    faixaProdutos.addEventListener("wheel", function(event) {
        event.preventDefault();
        faixaProdutos.scrollLeft = faixaProdutos.scrollLeft + event.deltaY;
    });
}

/* Validação rápida do arquivo de imagem antes do envio no formulário de cadastro */
const novaImagem = document.getElementById("novaImagem");
const infoArquivoImagem = document.getElementById("infoArquivoImagem");

if (novaImagem && infoArquivoImagem) {
    novaImagem.addEventListener("change", function() {
        if (this.files && this.files.length > 0) {
            const arquivo = this.files[0];
            const tamanhoMB = arquivo.size / (1024 * 1024);

            if (tamanhoMB > 5) {
                infoArquivoImagem.innerHTML = "Arquivo muito grande (" + tamanhoMB.toFixed(2) + " MB). Máximo permitido: 5 MB.";
                infoArquivoImagem.style.color = "#a52222";
                this.value = "";
            } else {
                infoArquivoImagem.innerHTML = "Imagem selecionada: " + arquivo.name + " (" + tamanhoMB.toFixed(2) + " MB)";
                infoArquivoImagem.style.color = "#008a45";
            }
        } else {
            infoArquivoImagem.innerHTML = "Formatos aceitos: JPG, PNG, GIF, WEBP ou AVIF (máx. 5 MB)";
            infoArquivoImagem.style.color = "#555555";
        }
    });
}

/* Confirmação segura ao excluir produto no admin.php */
const formsExcluir = document.querySelectorAll(".form-excluir-produto");
for (let i = 0; i < formsExcluir.length; i++) {
    formsExcluir[i].addEventListener("submit", function(event) {
        const nomeProduto = this.getAttribute("data-nome") || "este produto";
        if (!confirm('Deseja excluir o produto "' + nomeProduto + '"?')) {
            event.preventDefault();
        }
    });
}

/* Confirmação segura ao excluir produto no editarProdutos.php */
const botoesExcluirEditar = document.querySelectorAll(".btn-confirmar-excluir");
for (let i = 0; i < botoesExcluirEditar.length; i++) {
    botoesExcluirEditar[i].addEventListener("click", function(event) {
        const nomeProduto = this.getAttribute("data-nome") || "este produto";
        if (!confirm('Deseja excluir o produto "' + nomeProduto + '"?')) {
            event.preventDefault();
        }
    });
}
