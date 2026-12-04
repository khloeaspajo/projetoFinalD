<?php
session_start();

// Se já estiver logado, redireciona para a área correta
if (isset($_SESSION["logado"]) && $_SESSION["logado"] === true && isset($_SESSION["usuario_id"])) {
    if (isset($_SESSION["admin"]) && $_SESSION["admin"] === true) {
        header("Location: admin.php");
    } else {
        header("Location: inicio.php");
    }
    exit;
}

include "includes\conecta.php";

$mensagem = "";
$usuarioDigitado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuarioDigitado = trim($_POST["usuario"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if (empty($usuarioDigitado) || empty($senha)) {
        $mensagem = "Preencha usuário e senha.";
    } else {
        $sql = "SELECT * FROM usuarios WHERE email = ? OR nome = ?";
        $stmt = mysqli_prepare($conexao, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $usuarioDigitado, $usuarioDigitado);
            mysqli_stmt_execute($stmt);
            $resultado = mysqli_stmt_get_result($stmt);

            $usuarioAutenticado = null;

            if ($resultado && mysqli_num_rows($resultado) > 0) {
                while ($dadosUsuario = mysqli_fetch_assoc($resultado)) {
                    if (password_verify($senha, $dadosUsuario["senha"])) {
                        $usuarioAutenticado = $dadosUsuario;
                        break;
                    }
                }
            }

            mysqli_stmt_close($stmt);

            if ($usuarioAutenticado !== null) {
                $_SESSION["logado"] = true;
                $_SESSION["usuario_id"] = (int)$usuarioAutenticado["id"];
                $_SESSION["nome"] = $usuarioAutenticado["nome"];
                $_SESSION["email"] = $usuarioAutenticado["email"];
                $_SESSION["tipo"] = $usuarioAutenticado["tipo"];
                $_SESSION["admin"] = ($usuarioAutenticado["tipo"] === "admin");

                mysqli_close($conexao);

                if ($_SESSION["admin"] === true) {
                    header("Location: admin.php");
                    exit;
                } else {
                    header("Location: inicio.php");
                    exit;
                }
            } else {
                $mensagem = "Login ou senha incorretos!";
            }
        } else {
            $mensagem = "Erro ao consultar usuário no banco de dados.";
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
    <title>Ju'Khlo Beauty - Login</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body class="pagina-login">

    <div class="login-area">
        <div class="lado-esquerdo">
            <div class="caixa-login">
                <h1>Ju'Khlo Beauty</h1>
                <p class="subtitulo">Sua beleza, seu jeito.</p>

                <form id="formLogin" method="POST" action="index.php">
                    <label for="usuario">E-mail ou usuário</label>
                    <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($usuarioDigitado); ?>" required>

                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" required>

                    <p id="mensagemLogin" class="mensagem-form"><?php echo htmlspecialchars($mensagem); ?></p>

                    <button type="submit">Entrar</button>
                </form>

                <p class="link-login">
                    Ainda não tem conta?
                    <a href="cadastro.php">Cadastre-se</a>
                </p>
            </div>
        </div>

        <div class="imagem-marca">
            <img src="imagens/inicio.jpg" alt="Ju'Khlo Beauty">
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
