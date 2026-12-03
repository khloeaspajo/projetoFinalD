/* ==========================================
   PERFIL DO USUÁRIO — ATUALIZAÇÃO VISUAL
   ========================================== */

const dadosIniciaisUsuario = {
    nome: "Maria Clara Silva",
    email: "mariaclara@exemplo.com",
    cpf: "000.000.000-00",
    telefone: "(00) 90000-0000",
    endereco: "Rua das Flores, 123, Centro"
};

const exibirNome = document.getElementById("exibirNome");
const exibirEmail = document.getElementById("exibirEmail");
const exibirCpf = document.getElementById("exibirCpf");
const exibirTelefone = document.getElementById("exibirTelefone");
const exibirEndereco = document.getElementById("exibirEndereco");

const inputNome = document.getElementById("inputNome");
const inputEmail = document.getElementById("inputEmail");
const inputCpf = document.getElementById("inputCpf");
const inputTelefone = document.getElementById("inputTelefone");
const inputEndereco = document.getElementById("inputEndereco");

const formEditarPerfil = document.getElementById("formEditarPerfil");
const mensagemPerfil = document.getElementById("mensagemPerfil");

function carregarDadosIniciais() {
    exibirNome.innerHTML = dadosIniciaisUsuario.nome;
    exibirEmail.innerHTML = dadosIniciaisUsuario.email;
    exibirCpf.innerHTML = dadosIniciaisUsuario.cpf;
    exibirTelefone.innerHTML = dadosIniciaisUsuario.telefone;
    exibirEndereco.innerHTML = dadosIniciaisUsuario.endereco;

    inputNome.value = dadosIniciaisUsuario.nome;
    inputEmail.value = dadosIniciaisUsuario.email;
    inputCpf.value = dadosIniciaisUsuario.cpf;
    inputTelefone.value = dadosIniciaisUsuario.telefone;
    inputEndereco.value = dadosIniciaisUsuario.endereco;
}

formEditarPerfil.addEventListener("submit", function(event) {
    event.preventDefault();

    exibirNome.innerHTML = inputNome.value;
    exibirEmail.innerHTML = inputEmail.value;
    exibirCpf.innerHTML = inputCpf.value;
    exibirTelefone.innerHTML = inputTelefone.value;
    exibirEndereco.innerHTML = inputEndereco.value;

    mensagemPerfil.innerHTML = "Informações atualizadas com sucesso!";
});

carregarDadosIniciais();
