<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

include "includes\conecta.php";

$usuarioId = (int)$_SESSION["usuario_id"];
$mensagemPerfil = "";
$corMensagemPerfil = "#008a45";

if (isset($_SESSION["mensagem_perfil"])) {
    $mensagemPerfil = $_SESSION["mensagem_perfil"];
    $corMensagemPerfil = $_SESSION["cor_mensagem_perfil"] ?? "#008a45";
    unset($_SESSION["mensagem_perfil"]);
    unset($_SESSION["cor_mensagem_perfil"]);
}

// Salva as alterações do perfil
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $cpf = trim($_POST["cpf"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $endereco = trim($_POST["endereco"] ?? "");

    if (empty($nome) || empty($email) || empty($cpf) || empty($telefone) || empty($endereco)) {
        $_SESSION["mensagem_perfil"] = "Preencha todos os campos.";
        $_SESSION["cor_mensagem_perfil"] = "#a52222";
    } else {
        // Verifica se o e-mail já pertence a outro usuário
        $sqlEmail = "SELECT id FROM usuarios WHERE email = ? AND id != ?";
        $stmtEmail = mysqli_prepare($conexao, $sqlEmail);

        if ($stmtEmail) {
            mysqli_stmt_bind_param($stmtEmail, "si", $email, $usuarioId);
            mysqli_stmt_execute($stmtEmail);
            $resEmail = mysqli_stmt_get_result($stmtEmail);

            if ($resEmail && mysqli_num_rows($resEmail) > 0) {
                $_SESSION["mensagem_perfil"] = "Este e-mail já está em uso por outra conta.";
                $_SESSION["cor_mensagem_perfil"] = "#a52222";
                mysqli_stmt_close($stmtEmail);
            } else {
                mysqli_stmt_close($stmtEmail);

                $sqlUpd = "UPDATE usuarios SET nome = ?, email = ?, cpf = ?, telefone = ?, endereco = ? WHERE id = ?";
                $stmtUpd = mysqli_prepare($conexao, $sqlUpd);

                if ($stmtUpd) {
                    mysqli_stmt_bind_param($stmtUpd, "sssssi", $nome, $email, $cpf, $telefone, $endereco, $usuarioId);

                    if (mysqli_stmt_execute($stmtUpd)) {
                        $_SESSION["nome"] = $nome;
                        $_SESSION["email"] = $email;
                        $_SESSION["mensagem_perfil"] = "Informações atualizadas com sucesso!";
                        $_SESSION["cor_mensagem_perfil"] = "#008a45";
                    } else {
                        $_SESSION["mensagem_perfil"] = "Erro ao atualizar as informações no banco de dados.";
                        $_SESSION["cor_mensagem_perfil"] = "#a52222";
                    }

                    mysqli_stmt_close($stmtUpd);
                } else {
                    $_SESSION["mensagem_perfil"] = "Erro ao preparar atualização do perfil.";
                    $_SESSION["cor_mensagem_perfil"] = "#a52222";
                }
            }
        }
    }

    mysqli_close($conexao);
    header("Location: perfil.php");
    exit;
}

// Busca os dados atuais do usuário logado
$sqlBusca = "SELECT nome, email, cpf, telefone, endereco FROM usuarios WHERE id = ?";
$stmtBusca = mysqli_prepare($conexao, $sqlBusca);
mysqli_stmt_bind_param($stmtBusca, "i", $usuarioId);
mysqli_stmt_execute($stmtBusca);
$resBusca = mysqli_stmt_get_result($stmtBusca);
$usuario = mysqli_fetch_assoc($resBusca);
mysqli_stmt_close($stmtBusca);
mysqli_close($conexao);

if (!$usuario) {
    header("Location: sair.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ju'Khlo Beauty - Perfil</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="stylesheet" href="css/perfil.css">
</head>
<body>

    <?php include "topo.php"; ?>

    <main class="conteudo-perfil">
        <section class="caixa-perfil">
            <h1 class="titulo-bloco">PERFIL:</h1>

            <div class="area-foto-perfil">
                <img src="imagens/perfil.png" alt="Ícone de perfil do usuário" class="foto-perfil">
            </div>

            <div class="dados-perfil">
                <p id="exibirNome" class="dado-destaque"><?php echo htmlspecialchars($usuario["nome"]); ?></p>
                <p class="dado-destaque">email: <span id="exibirEmail"><?php echo htmlspecialchars($usuario["email"]); ?></span></p>
                <p class="dado-destaque">CPF: <span id="exibirCpf"><?php echo htmlspecialchars($usuario["cpf"] !== "" ? $usuario["cpf"] : "Não informado"); ?></span></p>
                <p class="dado-destaque">Telefone: <span id="exibirTelefone"><?php echo htmlspecialchars($usuario["telefone"]); ?></span></p>
                <p class="dado-endereco-titulo">Endereço:</p>
                <p id="exibirEndereco" class="dado-endereco-texto"><?php echo htmlspecialchars($usuario["endereco"] !== "" ? $usuario["endereco"] : "Não informado"); ?></p>
            </div>
        </section>

        <section class="caixa-cadastro-perfil">
            <h2 class="titulo-bloco">CADASTRO:</h2>

            <form id="formEditarPerfil" class="form-perfil" method="POST" action="perfil.php">
                <div class="linha-perfil">
                    <label for="inputNome" class="label-perfil">Nome:</label>
                    <input type="text" id="inputNome" name="nome" class="input-perfil" value="<?php echo htmlspecialchars($usuario["nome"]); ?>" required>
                </div>

                <div class="linha-perfil">
                    <label for="inputEmail" class="label-perfil">Email:</label>
                    <input type="email" id="inputEmail" name="email" class="input-perfil" value="<?php echo htmlspecialchars($usuario["email"]); ?>" required>
                </div>

                <div class="linha-perfil">
                    <label for="inputCpf" class="label-perfil">CPF:</label>
                    <input type="text" id="inputCpf" name="cpf" class="input-perfil" value="<?php echo htmlspecialchars($usuario["cpf"]); ?>" required>
                </div>

                <div class="linha-perfil">
                    <label for="inputTelefone" class="label-perfil">Telefone:</label>
                    <input type="text" id="inputTelefone" name="telefone" class="input-perfil" value="<?php echo htmlspecialchars($usuario["telefone"]); ?>" required>
                </div>

                <div class="linha-perfil">
                    <label for="inputEndereco" class="label-perfil">Endereço:</label>
                    <input type="text" id="inputEndereco" name="endereco" class="input-perfil" value="<?php echo htmlspecialchars($usuario["endereco"]); ?>" required>
                </div>

                <div class="area-botao-salvar">
                    <button type="submit" class="btn-salvar-perfil">SALVAR</button>
                </div>

                <p id="mensagemPerfil" class="mensagem-perfil" style="color: <?php echo $corMensagemPerfil; ?>;"><?php echo htmlspecialchars($mensagemPerfil); ?></p>
            </form>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
