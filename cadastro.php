<?php
session_start();
include "includes\conecta.php";

$mensagem = "";
$corMensagem = "#a52222";
$nome = "";
$email = "";
$telefone = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $senha = $_POST["senha"] ?? "";
    $confirmar = $_POST["confirmarSenha"] ?? "";

    if (empty($nome) || empty($email) || empty($telefone) || empty($senha) || empty($confirmar)) {
        $mensagem = "Preencha todos os campos.";
    } elseif ($senha !== $confirmar) {
        $mensagem = "As senhas não são iguais.";
    } else {
        // Verifica se o e-mail já está cadastrado
        $sqlVerifica = "SELECT id FROM usuarios WHERE email = ?";
        $stmtVerifica = mysqli_prepare($conexao, $sqlVerifica);

        if ($stmtVerifica) {
            mysqli_stmt_bind_param($stmtVerifica, "s", $email);
            mysqli_stmt_execute($stmtVerifica);
            $resultadoVerifica = mysqli_stmt_get_result($stmtVerifica);

            if ($resultadoVerifica && mysqli_num_rows($resultadoVerifica) > 0) {
                $mensagem = "Este e-mail já está cadastrado.";
                mysqli_stmt_close($stmtVerifica);
            } else {
                mysqli_stmt_close($stmtVerifica);

                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

                $sql = "INSERT INTO usuarios (nome, email, telefone, senha) VALUES (?, ?, ?, ?)";
                $stmt = mysqli_prepare($conexao, $sql);

                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ssss", $nome, $email, $telefone, $senhaHash);

                    if (mysqli_stmt_execute($stmt)) {
                        $corMensagem = "#008a45";
                        $mensagem = "Cadastro realizado com sucesso! Você já pode fazer login.";
                        $nome = "";
                        $email = "";
                        $telefone = "";
                    } else {
                        $mensagem = "Erro ao realizar cadastro no banco de dados.";
                    }

                    mysqli_stmt_close($stmt);
                } else {
                    $mensagem = "Erro ao preparar o comando de cadastro.";
                }
            }
        } else {
            $mensagem = "Erro ao verificar o e-mail no banco de dados.";
        }
    }
}

mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ju'Khlo Beauty - Cadastro</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body class="pagina-login">

    <div class="login-area">

        <!-- Metade esquerda: caixa de cadastro -->
        <div class="lado-esquerdo">
            <div class="caixa-login caixa-cadastro">

                <form id="formCadastro" method="POST" action="cadastro.php">

                    <label for="nomeCadastro">Nome</label>
                    <input type="text" id="nomeCadastro" name="nome" placeholder="Digite seu nome completo" value="<?php echo htmlspecialchars($nome); ?>" required>

                    <label for="emailCadastro">E-mail</label>
                    <input type="email" id="emailCadastro" name="email" placeholder="Digite seu e-mail" value="<?php echo htmlspecialchars($email); ?>" required>

                    <label for="telefoneCadastro">Telefone</label>
                    <input type="text" id="telefoneCadastro" name="telefone" placeholder="(00) 00000-0000" value="<?php echo htmlspecialchars($telefone); ?>" required>

                    <label for="senhaCadastro">Senha</label>
                    <input type="password" id="senhaCadastro" name="senha" placeholder="Crie uma senha" required>

                    <label for="confirmarSenha">Confirmar senha</label>
                    <input type="password" id="confirmarSenha" name="confirmarSenha" placeholder="Repita a senha" required>

                    <p id="mensagemCadastro" class="mensagem-form" style="color: <?php echo $corMensagem; ?>;"><?php echo htmlspecialchars($mensagem); ?></p>

                    <button type="submit">Cadastrar</button>

                    <p class="link-login">
                        <a href="index.php">Voltar ao login</a>
                    </p>

                </form>

            </div>
        </div>

        <!-- Metade direita: fotografia da marca -->
        <div class="imagem-marca">
            <img src="imagens/khloeeJu.jpg" alt="Ju'Khlo Beauty">
        </div>

    </div>

    <script src="js/script.js"></script>

</body>
</html>
