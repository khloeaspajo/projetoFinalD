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

function processarUploadNovaImagem($arquivo, &$erroUpload) {
    if (!isset($arquivo) || !isset($arquivo["error"]) || $arquivo["error"] === UPLOAD_ERR_NO_FILE) {
        return "";
    }

    if ($arquivo["error"] === UPLOAD_ERR_INI_SIZE || $arquivo["error"] === UPLOAD_ERR_FORM_SIZE) {
        $erroUpload = "A imagem ultrapassa o tamanho máximo permitido (5 MB).";
        return false;
    }

    if ($arquivo["error"] !== UPLOAD_ERR_OK) {
        $erroUpload = "Erro ao enviar a nova imagem.";
        return false;
    }

    $tamanhoMaximo = 5 * 1024 * 1024; // 5 MB
    if ($arquivo["size"] > $tamanhoMaximo) {
        $erroUpload = "A imagem deve ter no máximo 5 MB.";
        return false;
    }

    $extensoesPermitidas = array("jpg", "jpeg", "png", "gif", "webp", "avif");
    $extensao = strtolower(pathinfo($arquivo["name"], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas)) {
        $erroUpload = "Formato não permitido. Envie JPG, JPEG, PNG, GIF, WEBP ou AVIF.";
        return false;
    }

    if (empty($arquivo["tmp_name"]) || !is_uploaded_file($arquivo["tmp_name"])) {
        $erroUpload = "Arquivo temporário inválido.";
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

    $erroUpload = "Erro ao mover a imagem para a pasta imagens/produtos/.";
    return false;
}

$produtoSalvoId = 0;
$mensagemSalvar = "";
$corMensagemSalvar = "#008a45";

if (isset($_SESSION["mensagem_salvar"])) {
    $produtoSalvoId = (int)($_SESSION["produto_salvo_id"] ?? 0);
    $mensagemSalvar = $_SESSION["mensagem_salvar"];
    $corMensagemSalvar = $_SESSION["cor_mensagem_salvar"] ?? "#008a45";
    unset($_SESSION["produto_salvo_id"]);
    unset($_SESSION["mensagem_salvar"]);
    unset($_SESSION["cor_mensagem_salvar"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $acao = $_POST["acao"] ?? "";
    $id = (int)($_POST["id"] ?? 0);

    if ($acao == "salvar" && $id > 0) {
        $nome = trim($_POST["nome"] ?? "");
        $precoTexto = trim($_POST["preco"] ?? "");
        $imagemAtual = trim($_POST["imagem_atual"] ?? "");
        $quantidade = (int)($_POST["quantidade"] ?? 0);
        $desconto = (int)($_POST["desconto"] ?? 0);

        if ($quantidade < 0) {
            $quantidade = 0;
        }

        if ($desconto < 0) {
            $desconto = 0;
        } elseif ($desconto > 99) {
            $desconto = 99;
        }

        $preco = converterPreco($precoTexto);

        if (empty($nome) || $preco <= 0) {
            $_SESSION["produto_salvo_id"] = $id;
            $_SESSION["mensagem_salvar"] = "Informe um nome válido e um preço maior que zero.";
            $_SESSION["cor_mensagem_salvar"] = "#a52222";
        } else {
            $erroUpload = "";
            $novaImagem = processarUploadNovaImagem($_FILES["nova_imagem"] ?? null, $erroUpload);

            if ($novaImagem === false) {
                $_SESSION["produto_salvo_id"] = $id;
                $_SESSION["mensagem_salvar"] = $erroUpload;
                $_SESSION["cor_mensagem_salvar"] = "#a52222";
            } else {
                $imagemFinal = $novaImagem !== "" ? $novaImagem : $imagemAtual;

                $sqlUpd = "UPDATE produtos SET nome = ?, preco = ?, imagem = ?, quantidade = ?, desconto = ? WHERE id = ?";
                $stmtUpd = mysqli_prepare($conexao, $sqlUpd);

                if ($stmtUpd) {
                    mysqli_stmt_bind_param($stmtUpd, "sdsiii", $nome, $preco, $imagemFinal, $quantidade, $desconto, $id);

                    if (mysqli_stmt_execute($stmtUpd)) {
                        $_SESSION["produto_salvo_id"] = $id;
                        $_SESSION["mensagem_salvar"] = 'Alterações de "' . $nome . '" salvas com sucesso!';
                        $_SESSION["cor_mensagem_salvar"] = "#008a45";
                    } else {
                        $_SESSION["produto_salvo_id"] = $id;
                        $_SESSION["mensagem_salvar"] = "Erro ao salvar alterações no banco de dados.";
                        $_SESSION["cor_mensagem_salvar"] = "#a52222";
                    }

                    mysqli_stmt_close($stmtUpd);
                } else {
                    $_SESSION["produto_salvo_id"] = $id;
                    $_SESSION["mensagem_salvar"] = "Erro ao preparar atualização do produto.";
                    $_SESSION["cor_mensagem_salvar"] = "#a52222";
                }
            }
        }

        mysqli_close($conexao);
        header("Location: editarProdutos.php");
        exit;
    } elseif ($acao == "excluir" && $id > 0) {
        $sqlDel = "DELETE FROM produtos WHERE id = ?";
        $stmtDel = mysqli_prepare($conexao, $sqlDel);
        if ($stmtDel) {
            mysqli_stmt_bind_param($stmtDel, "i", $id);
            mysqli_stmt_execute($stmtDel);
            mysqli_stmt_close($stmtDel);
        }

        mysqli_close($conexao);
        header("Location: editarProdutos.php");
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
    <title>Ju'Khlo Beauty - Editar Produtos</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="stylesheet" href="css/editarProdutos.css">
</head>
<body>

    <?php include "topo.php"; ?>

    <main class="conteudo-editar">
        <div class="topo-pagina-editar">
            <h1 class="titulo-pagina-editar">EDITAR PRODUTOS:</h1>
            <a href="admin.php" class="btn-voltar-admin">Voltar ao Painel</a>
        </div>

        <section id="listaEditarProdutos" class="lista-editar">
            <?php if (count($produtos) == 0): ?>
                <p class="lista-vazia">Nenhum produto cadastrado.</p>
            <?php else: ?>
                <?php foreach ($produtos as $produto): ?>
                    <form method="POST" action="editarProdutos.php" enctype="multipart/form-data" class="card-editar-produto">
                        <input type="hidden" name="id" value="<?php echo $produto["id"]; ?>">
                        <input type="hidden" name="imagem_atual" value="<?php echo htmlspecialchars($produto["imagem"]); ?>">

                        <div class="caixa-img-editar">
                            <img src="<?php echo htmlspecialchars($produto["imagem"]); ?>" alt="<?php echo htmlspecialchars($produto["nome"]); ?>" class="img-editar">
                        </div>

                        <div class="area-campos-editar">
                            <div class="topo-campos">
                                <div class="lista-inputs">
                                    <input type="text" name="nome" class="campo-editar" value="<?php echo htmlspecialchars($produto["nome"]); ?>" placeholder="Nome do produto" required>
                                    <input type="text" name="preco" class="campo-editar" value="R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?>" placeholder="Preço (Ex.: 59,90)" required>
                                    <label class="label-trocar-foto">
                                        Trocar foto (opcional):
                                        <input type="file" name="nova_imagem" class="campo-editar-arquivo" accept=".jpg,.jpeg,.png,.gif,.webp,.avif">
                                    </label>
                                </div>

                                <div class="coluna-numeros-editar">
                                    <div class="caixa-quant">
                                        <span class="label-quant">QUANT:</span>
                                        <input type="number" name="quantidade" min="0" class="input-quant" value="<?php echo (int)$produto["quantidade"]; ?>" required>
                                    </div>

                                    <div class="caixa-quant">
                                        <span class="label-quant">DESC%:</span>
                                        <input type="number" name="desconto" min="0" max="99" class="input-quant" value="<?php echo (int)$produto["desconto"]; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="botoes-editar">
                                <button type="submit" name="acao" value="excluir" class="btn-excluir-item btn-confirmar-excluir" data-nome="<?php echo htmlspecialchars($produto["nome"], ENT_QUOTES, "UTF-8"); ?>">EXCLUIR</button>
                                <button type="submit" name="acao" value="salvar" class="btn-salvar-item">SALVAR</button>
                            </div>

                            <p class="mensagem-salvar" style="color: <?php echo $corMensagemSalvar; ?>;">
                                <?php
                                if ($produtoSalvoId == (int)$produto["id"]) {
                                    echo htmlspecialchars($mensagemSalvar);
                                }
                                ?>
                            </p>
                        </div>
                    </form>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>

    <script src="js/script.js"></script>
    <script src="js/admin.js"></script>
</body>
</html>
