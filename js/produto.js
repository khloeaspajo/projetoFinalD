/* ==========================================
   PRODUTO — SELETOR DE ESTRELAS PARA AVALIAÇÃO
   ========================================== */

const inputEstrelas = document.getElementById("inputEstrelas");
const textoNotaSelecionada = document.getElementById("textoNotaSelecionada");
const botoesEstrela = document.querySelectorAll(".btn-estrela");

if (inputEstrelas && botoesEstrela.length > 0) {
    const descricoesNota = {
        1: "1 estrela (Ruim)",
        2: "2 estrelas (Regular)",
        3: "3 estrelas (Bom)",
        4: "4 estrelas (Muito bom)",
        5: "5 estrelas (Excelente)"
    };

    function atualizarEstrelasVisuais(nota) {
        for (let i = 0; i < botoesEstrela.length; i++) {
            const valorBotao = parseInt(botoesEstrela[i].getAttribute("data-valor"), 10);
            if (valorBotao <= nota) {
                botoesEstrela[i].setAttribute("class", "btn-estrela ativa");
            } else {
                botoesEstrela[i].setAttribute("class", "btn-estrela");
            }
        }

        if (textoNotaSelecionada && descricoesNota[nota]) {
            textoNotaSelecionada.innerHTML = descricoesNota[nota];
        }
    }

    for (let i = 0; i < botoesEstrela.length; i++) {
        botoesEstrela[i].addEventListener("click", function() {
            const notaEscolhida = parseInt(this.getAttribute("data-valor"), 10);
            inputEstrelas.value = notaEscolhida;
            atualizarEstrelasVisuais(notaEscolhida);
        });
    }

    atualizarEstrelasVisuais(parseInt(inputEstrelas.value, 10) || 5);
}
