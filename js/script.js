/* ==========================================
   SCRIPT GERAL — JU'KHLO BEAUTY
   Funções simples compartilhadas entre as telas
   (Sem banco de dados e sem armazenamento permanente)
   ========================================== */

/* Botão X para limpar a barra de pesquisa em todas as páginas */
const campoPesquisa = document.getElementById("campoPesquisa");
const btnLimparPesquisa = document.getElementById("btnLimparPesquisa");

if (campoPesquisa && btnLimparPesquisa) {
    btnLimparPesquisa.addEventListener("click", function() {
        campoPesquisa.value = "";
    });
}

/* Fluxo visual simples da tela de login (index.html) */
const formLogin = document.getElementById("formLogin");

if (formLogin) {
    formLogin.addEventListener("submit", function(event) {
        event.preventDefault();

        const usuario = document.getElementById("usuario").value.toLowerCase();

        if (usuario === "admin") {
            window.location.href = "admin.html";
        } else {
            window.location.href = "inicio.html";
        }
    });
}

/* Validação visual simples da tela de cadastro (cadastro.html) */
const formCadastro = document.getElementById("formCadastro");

if (formCadastro) {
    formCadastro.addEventListener("submit", function(event) {
        event.preventDefault();

        const senha = document.getElementById("senhaCadastro").value;
        const confirmar = document.getElementById("confirmarSenha").value;
        const mensagem = document.getElementById("mensagemCadastro");

        if (senha !== confirmar) {
            mensagem.style.color = "#a52222";
            mensagem.innerHTML = "As senhas não são iguais.";
        } else {
            mensagem.style.color = "#008a45";
            mensagem.innerHTML = "Cadastro demonstrativo realizado! (Sem banco de dados)";
            formCadastro.reset();
        }
    });
}
