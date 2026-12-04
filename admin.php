<?php
session_start();

if (!isset($_SESSION["logado"]) || $_SESSION["logado"] !== true || !isset($_SESSION["admin"]) || $_SESSION["admin"] !== true) {
    if (isset($_SESSION["usuario_id"])) {
        header("Location: inicio.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

include "includes\conecta.php";

function converterPreco($valorTexto) {
    $limpo = str_replace("R$", "", $valorTexto);
    $limpo = trim($limpo);
    if (strpos($limpo, ",") !== false) {
        $limpo = str_replace(".", "", $limpo);
        $limpo = str_replace(",", ".", $limpo);
    }
    if (!is_numeric($limpo)) {
        return 0.0;
    }
    return (float)$limpo;
}

function processarUploadImagem($arquivo, &$erroUpload) {
    if (!isset($arquivo) || !isset($arquivo["error"])) {
        return "";
    }

    if ($arquivo["error"] === UPLOAD_ERR_NO_FILE) {
        return "";
    }

    if ($arquivo["error"] === UPLOAD_ERR_INI_SIZE || $arquivo["error"] === UPLOAD_ERR_FORM_SIZE) {
        $erroUpload = "A imagem ultrapassa o tamanho máximo permitido (5 MB).";
        return false;
    }

    if ($arquivo["error"] !== UPLOAD_ERR_OK) {
        $erroUpload = "Erro ao enviar a imagem. Tente novamente.";
        return false;
    }

    $tamanhoMaximo = 5 * 1024 * 1024; // 5 MB
    if ($arquivo["size"] > $tamanhoMaximo) {
        $erroUpload = "A imagem é muito grande. O tamanho máximo aceito é 5 MB.";
        return false;
    }

    $extensoesPermitidas = array("jpg", "jpeg", "png", "gif", "webp", "avif");
    $extensao = strtolower(pathinfo($arquivo["name"], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas)) {
        $erroUpload = "Formato de imagem não aceito. Utilize JPG, JPEG, PNG, GIF, WEBP ou AVIF.";
        return false;
    }

    if (empty($arquivo["tmp_name"]) || !is_uploaded_file($arquivo["tmp_name"])) {
        $erroUpload = "Arquivo temporário inválido no envio da imagem.";
        return false;
    }

    $pastaDestino = "imagens/produtos/";
    if (!is_dir($pastaDestino)) {
        if (!mkdir($pastaDestino, 0777, true)) {
            $erroUpload = "Não foi possível criar a pasta de destino das imagens.";
            return false;
        }
    }

    $nomeArquivo = "produto_" . time() . "_" . rand(1000, 9999) . "." . $extensao;
    $caminhoDestino = $pastaDestino . $nomeArquivo;

    if (move_uploaded_file($arquivo["tmp_name"], $caminhoDestino)) {
        return $caminhoDestino;
    }

    $erroUpload = "Não foi possível salvar a imagem na pasta imagens/produtos/.";
    return false;
}

$mensagemAdmin = "";
$corMensagemAdmin = "#008a45";

if (isset($_SESSION["mensagem_admin"])) {
    $mensagemAdmin = $_SESSION["mensagem_admin"];
    $corMensagemAdmin = $_SESSION["cor_mensagem_admin"] ?? "#008a45";
    unset($_SESSION["mensagem_admin"]);
    unset($_SESSION["cor_mensagem_admin"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST) && empty($_FILES) && isset($_SERVER["CONTENT_LENGTH"]) && (int)$_SERVER["CONTENT_LENGTH"] > 0) {
        $_SESSION["mensagem_admin"] = "O arquivo enviado ultrapassa o limite permitido pelo servidor.";
        $_SESSION["cor_mensagem_admin"] = "#a52222";
        mysqli_close($conexao);
        header("Location: admin.php");
        exit;
    }

    $acao = $_POST["acao"] ?? "";

    if ($acao == "adicionar") {
        $nome = trim($_POST["nome"] ?? "");
        $precoTexto = trim($_POST["preco"] ?? "");
        $quantidade = (int)($_POST["quantidade"] ?? 0);
        $desconto = (int)($_POST["desconto"] ?? 0);

        if ($desconto < 0) {
            $desconto = 0;
        } elseif ($desconto > 99) {
            $desconto = 99;
        }

        $preco = converterPreco($precoTexto);

        if (empty($nome) || $preco <= 0 || $quantidade < 1) {
            $_SESSION["mensagem_admin"] = "Preencha corretamente nome, preço (maior que zero) e quantidade (mínimo 1).";
            $_SESSION["cor_mensagem_admin"] = "#a52222";
        } else {
            $erroUpload = "";
            $caminhoImagem = processarUploadImagem($_FILES["imagem"] ?? null, $erroUpload);

            if ($caminhoImagem === false) {
                $_SESSION["mensagem_admin"] = $erroUpload;
                $_SESSION["cor_mensagem_admin"] = "#a52222";
            } elseif ($caminhoImagem === "") {
                $_SESSION["mensagem_admin"] = "Selecione uma imagem para o produto antes de postar.";
                $_SESSION["cor_mensagem_admin"] = "#a52222";
            } else {
                $sqlIns = "INSERT INTO produtos (nome, preco, quantidade, imagem, desconto) VALUES (?, ?, ?, ?, ?)";
                $stmtIns = mysqli_prepare($conexao, $sqlIns);

                if ($stmtIns) {
                    mysqli_stmt_bind_param($stmtIns, "sdisi", $nome, $preco, $quantidade, $caminhoImagem, $desconto);

                    if (mysqli_stmt_execute($stmtIns)) {
                        $_SESSION["mensagem_admin"] = 'Produto "' . $nome . '" adicionado com sucesso!';
                        $_SESSION["cor_mensagem_admin"] = "#008a45";
                    } else {
                        $_SESSION["mensagem_admin"] = "Erro ao gravar o produto no banco de dados.";
                        $_SESSION["cor_mensagem_admin"] = "#a52222";
                    }

                    mysqli_stmt_close($stmtIns);
                } else {
                    $_SESSION["mensagem_admin"] = "Erro ao preparar o cadastro do produto.";
                    $_SESSION["cor_mensagem_admin"] = "#a52222";
                }
            }
        }

        mysqli_close($conexao);
        header("Location: admin.php");
        exit;
    } elseif ($acao == "excluir") {
        $idExcluir = (int)($_POST["id"] ?? 0);

        if ($idExcluir > 0) {
            $sqlDel = "DELETE FROM produtos WHERE id = ?";
            $stmtDel = mysqli_prepare($conexao, $sqlDel);

            if ($stmtDel) {
                mysqli_stmt_bind_param($stmtDel, "i", $idExcluir);

                if (mysqli_stmt_execute($stmtDel)) {
                    $_SESSION["mensagem_admin"] = "Produto excluído com sucesso!";
                    $_SESSION["cor_mensagem_admin"] = "#008a45";
                } else {
                    $_SESSION["mensagem_admin"] = "Erro ao excluir produto no banco de dados.";
                    $_SESSION["cor_mensagem_admin"] = "#a52222";
                }

                mysqli_stmt_close($stmtDel);
            }
        }

        mysqli_close($conexao);
        header("Location: admin.php");
        exit;
    }
}

// Busca todos os produtos cadastrados no banco
$produtos = [];
$sqlListar = "SELECT * FROM produtos ORDER BY id ASC";
$resultado = mysqli_query($conexao, $sqlListar);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($row = mysqli_fetch_assoc($resultado)) {
        $produtos[] = $row;
    }
}

mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ju'Khlo Beauty - Administração</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

    <?php include "topo.php"; ?>

    <main class="conteudo-admin">
        <section id="secaoProdutos" class="caixa-produtos-admin">
            <div class="topo-admin-produtos">
                <h1 class="titulo-admin-produtos">PRODUTOS CADASTRADOS:</h1>
                <div class="acoes-topo-admin">
                    <a href="pedidos.php" class="btn-pedidos-topo">Pedidos</a>
                    <a href="editarProdutos.php" class="btn-editar-topo">Editar</a>
                </div>
            </div>

            <div id="faixaProdutos" class="faixa-produtos">
                <?php if (count($produtos) == 0): ?>
                    <p class="faixa-vazia">Nenhum produto cadastrado.</p>
                <?php else: ?>
                    <?php foreach ($produtos as $produto): ?>
                        <div class="card-admin" title="<?php echo htmlspecialchars($produto["nome"]); ?> - R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?>">
                            <img src="<?php echo htmlspecialchars($produto["imagem"]); ?>" alt="<?php echo htmlspecialchars($produto["nome"]); ?>" class="img-card-admin">
                            <p class="nome-card-admin"><?php echo htmlspecialchars($produto["nome"]); ?></p>
                            <form method="POST" action="admin.php" class="form-excluir-produto" data-nome="<?php echo htmlspecialchars($produto["nome"], ENT_QUOTES, "UTF-8"); ?>" style="width: 100%;">
                                <input type="hidden" name="acao" value="excluir">
                                <input type="hidden" name="id" value="<?php echo $produto["id"]; ?>">
                                <button type="submit" class="btn-excluir-card">excluir</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <section id="secaoAdicionar" class="caixa-adicionar-produto">
            <div class="cabecalho-adicionar">
                <h2 class="titulo-adicionar">ADICIONAR PRODUTO</h2>
                <p class="subtitulo-adicionar">Preencha as informações abaixo para cadastrar um novo produto no catálogo da Ju'Khlo Beauty.</p>
            </div>

            <?php if ($mensagemAdmin !== ""): ?>
                <p id="mensagemAdmin" class="mensagem-admin mensagem-admin-visivel" style="color: <?php echo $corMensagemAdmin; ?>; border-color: <?php echo $corMensagemAdmin; ?>;"><?php echo htmlspecialchars($mensagemAdmin); ?></p>
            <?php else: ?>
                <p id="mensagemAdmin" class="mensagem-admin"></p>
            <?php endif; ?>

            <form id="formAdicionarProduto" class="corpo-adicionar" method="POST" action="admin.php" enctype="multipart/form-data">
                <input type="hidden" name="acao" value="adicionar">

                <div class="campos-adicionar">
                    <div class="linha-campo campo-largura-total">
                        <label for="novoNome" class="label-campo">NOME DO PRODUTO</label>
                        <input type="text" id="novoNome" name="nome" class="input-campo" placeholder="Ex.: Batom Rosé Matte" required>
                    </div>

                    <div class="linha-campo">
                        <label for="novoPreco" class="label-campo">PREÇO (R$)</label>
                        <input type="text" id="novoPreco" name="preco" class="input-campo" placeholder="Ex.: 59,90" required>
                    </div>

                    <div class="linha-campo">
                        <label for="novaQuantidade" class="label-campo">QUANTIDADE EM ESTOQUE</label>
                        <input type="number" id="novaQuantidade" name="quantidade" class="input-campo" min="1" placeholder="Ex.: 10" required>
                    </div>

                    <div class="linha-campo">
                        <label for="novoDesconto" class="label-campo">DESCONTO (%)</label>
                        <input type="number" id="novoDesconto" name="desconto" class="input-campo" min="0" max="99" value="0" placeholder="Ex.: 10">
                    </div>

                    <div class="linha-campo">
                        <label for="novaImagem" class="label-campo">FOTO DO PRODUTO</label>
                        <div class="area-input-arquivo">
                            <input type="file" id="novaImagem" name="imagem" class="input-arquivo" accept=".jpg,.jpeg,.png,.gif,.webp,.avif" required>
                            <span id="infoArquivoImagem" class="dica-arquivo">Formatos aceitos: JPG, PNG, GIF, WEBP ou AVIF (máx. 5 MB)</span>
                        </div>
                    </div>
                </div>

                <div class="area-botao-postar">
                    <button type="submit" class="btn-postar">POSTAR PRODUTO</button>
                </div>
            </form>
        </section>
    </main>

    <script src="js/script.js"></script>
    <script src="js/admin.js"></script>
</body>
</html>
