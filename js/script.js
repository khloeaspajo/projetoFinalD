/* ==========================================
   SCRIPT GERAL — JU'KHLO BEAUTY
   Funções DOM compartilhadas entre as telas
   ========================================== */

/* Menu suspenso acessível pela logo */
const areaLogoMenu = document.getElementById("areaLogoMenu");
const btnLogoMenu = document.getElementById("btnLogoMenu");
const menuLogoDropdown = document.getElementById("menuLogoDropdown");

if (btnLogoMenu && menuLogoDropdown) {
    function fecharMenuLogo() {
        menuLogoDropdown.style.display = "none";
        btnLogoMenu.setAttribute("aria-expanded", "false");
    }

    function abrirMenuLogo() {
        menuLogoDropdown.style.display = "block";
        btnLogoMenu.setAttribute("aria-expanded", "true");
    }

    btnLogoMenu.addEventListener("click", function(event) {
        event.stopPropagation();
        if (menuLogoDropdown.style.display === "block") {
            fecharMenuLogo();
        } else {
            abrirMenuLogo();
        }
    });

    /* Fecha ao clicar em qualquer opção do menu */
    const itensDropdown = document.querySelectorAll(".item-dropdown");
    for (let i = 0; i < itensDropdown.length; i++) {
        itensDropdown[i].addEventListener("click", function() {
            fecharMenuLogo();
        });
    }

    /* Fecha ao clicar fora do menu */
    document.addEventListener("click", function(event) {
        if (areaLogoMenu && !areaLogoMenu.contains(event.target)) {
            fecharMenuLogo();
        }
    });

    /* Fecha ao pressionar a tecla Escape */
    document.addEventListener("keydown", function(event) {
        if (event.key === "Escape") {
            fecharMenuLogo();
        }
    });
}

/* Botão X para limpar a barra de pesquisa em todas as páginas */
const campoPesquisa = document.getElementById("campoPesquisa");
const btnLimparPesquisa = document.getElementById("btnLimparPesquisa");

if (campoPesquisa && btnLimparPesquisa) {
    btnLimparPesquisa.addEventListener("click", function() {
        campoPesquisa.value = "";
        campoPesquisa.focus();
    });
}

/* Validação rápida no navegador antes de enviar o cadastro ao PHP */
const formCadastro = document.getElementById("formCadastro");

if (formCadastro) {
    formCadastro.addEventListener("submit", function(event) {
        const senha = document.getElementById("senhaCadastro").value;
        const confirmar = document.getElementById("confirmarSenha").value;
        const mensagem = document.getElementById("mensagemCadastro");

        if (senha !== confirmar) {
            event.preventDefault();
            mensagem.style.color = "#a52222";
            mensagem.innerHTML = "As senhas não são iguais.";
        }
    });
}
