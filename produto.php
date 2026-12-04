<?php
session_start();
include "includes\conecta.php";

function calcularDesconto($valor, $desconto) {
    return $valor - ($valor * $desconto / 100);
}

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id > 0) {
    $sql = "SELECT * FROM produtos WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $produto = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($stmt);
} else {
    $produto = null;
}

// Se não informou id válido, carrega o primeiro produto disponível
if (!$produto) {
    $resultadoPrimeiro = mysqli_query($conexao, "SELECT * FROM produtos ORDER BY id ASC LIMIT 1");
    $produto = mysqli_fetch_assoc($resultadoPrimeiro);
}

if (!$produto) {
    mysqli_close($conexao);
    header("Location: produtos.php");
    exit;
}

$produtoId = (int)$produto["id"];
$mensagemAdicionado = "";
$corMensagemProduto = "#008a45";
$mensagemAvaliacao = "";
$corMensagemAvaliacao = "#008a45";
$qtdNoCarrinho = 1;

if (isset($_SESSION["mensagem_produto"])) {
    $mensagemAdicionado = $_SESSION["mensagem_produto"];
    $corMensagemProduto = $_SESSION["cor_mensagem_produto"] ?? "#008a45";
    unset($_SESSION["mensagem_produto"]);
    unset($_SESSION["cor_mensagem_produto"]);
}

if (isset($_SESSION["mensagem_avaliacao"])) {
    $mensagemAvaliacao = $_SESSION["mensagem_avaliacao"];
    $corMensagemAvaliacao = $_SESSION["cor_mensagem_avaliacao"] ?? "#008a45";
    unset($_SESSION["mensagem_avaliacao"]);
    unset($_SESSION["cor_mensagem_avaliacao"]);
}

// Processa o envio de uma nova avaliação
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["enviar_avaliacao"])) {
    if (!isset($_SESSION["usuario_id"])) {
        mysqli_close($conexao);
        header("Location: index.php");
        exit;
    }

    $usuarioIdSessao = (int)$_SESSION["usuario_id"];
    $estrelas = (int)($_POST["estrelas"] ?? 0);
    $comentario = trim($_POST["comentario"] ?? "");

    if ($estrelas < 1 || $estrelas > 5) {
        $_SESSION["mensagem_avaliacao"] = "Selecione uma nota entre 1 e 5 estrelas.";
        $_SESSION["cor_mensagem_avaliacao"] = "#a52222";
    } elseif (empty($comentario)) {
        $_SESSION["mensagem_avaliacao"] = "Escreva um comentário antes de publicar sua avaliação.";
        $_SESSION["cor_mensagem_avaliacao"] = "#a52222";
    } else {
        // Busca o nome real do usuário autenticado diretamente no banco (impede falsificação de perfil)
        $sqlUsr = "SELECT id, nome FROM usuarios WHERE id = ?";
        $stmtUsr = mysqli_prepare($conexao, $sqlUsr);
        mysqli_stmt_bind_param($stmtUsr, "i", $usuarioIdSessao);
        mysqli_stmt_execute($stmtUsr);
        $resUsr = mysqli_stmt_get_result($stmtUsr);
        $dadosUsr = $resUsr ? mysqli_fetch_assoc($resUsr) : null;
        mysqli_stmt_close($stmtUsr);

        if (!$dadosUsr) {
            $_SESSION["mensagem_avaliacao"] = "Usuário inválido. Faça login novamente.";
            $_SESSION["cor_mensagem_avaliacao"] = "#a52222";
        } else {
            // Impede avaliações duplicadas do mesmo usuário no mesmo produto
            $sqlDup = "SELECT id FROM avaliacoes WHERE produto_id = ? AND usuario_id = ?";
            $stmtDup = mysqli_prepare($conexao, $sqlDup);
            mysqli_stmt_bind_param($stmtDup, "ii", $produtoId, $usuarioIdSessao);
            mysqli_stmt_execute($stmtDup);
            $resDup = mysqli_stmt_get_result($stmtDup);

            if ($resDup && mysqli_num_rows($resDup) > 0) {
                mysqli_stmt_close($stmtDup);
                $_SESSION["mensagem_avaliacao"] = "Você já avaliou este produto.";
                $_SESSION["cor_mensagem_avaliacao"] = "#a52222";
            } else {
                mysqli_stmt_close($stmtDup);

                $nomeAvaliador = $dadosUsr["nome"];
                $sqlInsAv = "INSERT INTO avaliacoes (produto_id, usuario_id, nome_avaliador, estrelas, comentario) VALUES (?, ?, ?, ?, ?)";
                $stmtInsAv = mysqli_prepare($conexao, $sqlInsAv);

                if ($stmtInsAv) {
                    mysqli_stmt_bind_param($stmtInsAv, "iisis", $produtoId, $usuarioIdSessao, $nomeAvaliador, $estrelas, $comentario);

                    if (mysqli_stmt_execute($stmtInsAv)) {
                        $_SESSION["mensagem_avaliacao"] = "Avaliação publicada com sucesso! Obrigado pelo seu comentário.";
                        $_SESSION["cor_mensagem_avaliacao"] = "#008a45";
                    } else {
                        $_SESSION["mensagem_avaliacao"] = "Erro ao salvar sua avaliação no banco de dados.";
                        $_SESSION["cor_mensagem_avaliacao"] = "#a52222";
                    }

                    mysqli_stmt_close($stmtInsAv);
                } else {
                    $_SESSION["mensagem_avaliacao"] = "Erro ao preparar o cadastro da avaliação.";
                    $_SESSION["cor_mensagem_avaliacao"] = "#a52222";
                }
            }
        }
    }

    mysqli_close($conexao);
    header("Location: produto.php?id=" . $produtoId . "#avaliacoes");
    exit;
}

// Processa o botão "Adicionar ao carrinho"
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["adicionar_carrinho"])) {
    if (!isset($_SESSION["usuario_id"])) {
        mysqli_close($conexao);
        header("Location: index.php");
        exit;
    }

    $usuarioId = (int)$_SESSION["usuario_id"];

    if ((int)$produto["quantidade"] <= 0) {
        $_SESSION["mensagem_produto"] = "Produto esgotado no momento.";
        $_SESSION["cor_mensagem_produto"] = "#a52222";
    } else {
        $sqlBuscaCar = "SELECT id, quantidade FROM carrinho WHERE usuario_id = ? AND produto_id = ?";
        $stmtBuscaCar = mysqli_prepare($conexao, $sqlBuscaCar);
        mysqli_stmt_bind_param($stmtBuscaCar, "ii", $usuarioId, $produtoId);
        mysqli_stmt_execute($stmtBuscaCar);
        $resBuscaCar = mysqli_stmt_get_result($stmtBuscaCar);

        if ($resBuscaCar && mysqli_num_rows($resBuscaCar) > 0) {
            $itemCar = mysqli_fetch_assoc($resBuscaCar);
            $novaQtd = (int)$itemCar["quantidade"] + 1;
            mysqli_stmt_close($stmtBuscaCar);

            if ($novaQtd > (int)$produto["quantidade"]) {
                $novaQtd = (int)$produto["quantidade"];
                $_SESSION["mensagem_produto"] = "Quantidade máxima disponível em estoque atingida (" . $novaQtd . ").";
                $_SESSION["cor_mensagem_produto"] = "#a52222";
            } else {
                $sqlUpdCar = "UPDATE carrinho SET quantidade = ? WHERE id = ?";
                $stmtUpdCar = mysqli_prepare($conexao, $sqlUpdCar);
                mysqli_stmt_bind_param($stmtUpdCar, "ii", $novaQtd, $itemCar["id"]);

                if (mysqli_stmt_execute($stmtUpdCar)) {
                    $_SESSION["mensagem_produto"] = "Produto adicionado ao carrinho! (" . $novaQtd . " unidades)";
                    $_SESSION["cor_mensagem_produto"] = "#008a45";
                } else {
                    $_SESSION["mensagem_produto"] = "Erro ao atualizar carrinho.";
                    $_SESSION["cor_mensagem_produto"] = "#a52222";
                }

                mysqli_stmt_close($stmtUpdCar);
            }
        } else {
            mysqli_stmt_close($stmtBuscaCar);

            $sqlInsCar = "INSERT INTO carrinho (usuario_id, produto_id, quantidade) VALUES (?, ?, 1)";
            $stmtInsCar = mysqli_prepare($conexao, $sqlInsCar);
            mysqli_stmt_bind_param($stmtInsCar, "ii", $usuarioId, $produtoId);

            if (mysqli_stmt_execute($stmtInsCar)) {
                $_SESSION["mensagem_produto"] = "Produto adicionado ao carrinho! (1 unidade)";
                $_SESSION["cor_mensagem_produto"] = "#008a45";
            } else {
                $_SESSION["mensagem_produto"] = "Erro ao adicionar produto ao carrinho.";
                $_SESSION["cor_mensagem_produto"] = "#a52222";
            }

            mysqli_stmt_close($stmtInsCar);
        }
    }

    mysqli_close($conexao);
    header("Location: produto.php?id=" . $produtoId);
    exit;
}

if (isset($_SESSION["usuario_id"])) {
    // Mostra quantas unidades já existem no carrinho do usuário logado
    $usuarioId = (int)$_SESSION["usuario_id"];
    $sqlQtd = "SELECT quantidade FROM carrinho WHERE usuario_id = ? AND produto_id = ?";
    $stmtQtd = mysqli_prepare($conexao, $sqlQtd);
    mysqli_stmt_bind_param($stmtQtd, "ii", $usuarioId, $produtoId);
    mysqli_stmt_execute($stmtQtd);
    $resQtd = mysqli_stmt_get_result($stmtQtd);

    if ($resQtd && ($rowQtd = mysqli_fetch_assoc($resQtd))) {
        $qtdNoCarrinho = (int)$rowQtd["quantidade"];
    }

    mysqli_stmt_close($stmtQtd);
}

// Verifica se o usuário logado já avaliou este produto
$usuarioLogadoId = isset($_SESSION["usuario_id"]) ? (int)$_SESSION["usuario_id"] : 0;
$nomeUsuarioLogado = isset($_SESSION["nome"]) ? $_SESSION["nome"] : "";
$usuarioJaAvaliou = false;

if ($usuarioLogadoId > 0) {
    $sqlJa = "SELECT id FROM avaliacoes WHERE produto_id = ? AND usuario_id = ?";
    $stmtJa = mysqli_prepare($conexao, $sqlJa);
    if ($stmtJa) {
        mysqli_stmt_bind_param($stmtJa, "ii", $produtoId, $usuarioLogadoId);
        mysqli_stmt_execute($stmtJa);
        $resJa = mysqli_stmt_get_result($stmtJa);
        if ($resJa && mysqli_num_rows($resJa) > 0) {
            $usuarioJaAvaliou = true;
        }
        mysqli_stmt_close($stmtJa);
    }
}

// Busca todas as avaliações do produto vinculadas ao perfil do usuário
$avaliacoes = [];
$somaEstrelas = 0;
$sqlAval = "SELECT a.id, a.produto_id, a.usuario_id, COALESCE(u.nome, a.nome_avaliador) AS nome_exibicao, a.estrelas, a.comentario
            FROM avaliacoes a
            LEFT JOIN usuarios u ON a.usuario_id = u.id
            WHERE a.produto_id = ?
            ORDER BY a.id DESC";
$stmtAval = mysqli_prepare($conexao, $sqlAval);
if ($stmtAval) {
    mysqli_stmt_bind_param($stmtAval, "i", $produtoId);
    mysqli_stmt_execute($stmtAval);
    $resAval = mysqli_stmt_get_result($stmtAval);

    if ($resAval) {
        while ($rowAval = mysqli_fetch_assoc($resAval)) {
            $avaliacoes[] = $rowAval;
            $somaEstrelas += (int)$rowAval["estrelas"];
        }
    }

    mysqli_stmt_close($stmtAval);
}

$totalAvaliacoes = count($avaliacoes);
$mediaEstrelas = $totalAvaliacoes > 0 ? ($somaEstrelas / $totalAvaliacoes) : 0;

mysqli_close($conexao);

// Cálculos de preço e parcelamento
$precoOriginal = (float)$produto["preco"];
$desconto = (int)$produto["desconto"];
$precoAtual = $desconto > 0 ? calcularDesconto($precoOriginal, $desconto) : $precoOriginal;
$valorParcela = $precoAtual / 6;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ju'Khlo Beauty - <?php echo htmlspecialchars($produto["nome"]); ?></title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="stylesheet" href="css/produto.css">
</head>
<body>

    <?php include "topo.php"; ?>

    <main class="conteudo-produto">
        <section class="area-principal-produto">
            <div class="caixa-foto-produto">
                <img id="fotoProduto" src="<?php echo htmlspecialchars($produto["imagem"]); ?>" alt="<?php echo htmlspecialchars($produto["nome"]); ?>">
            </div>

            <div class="coluna-info-produto">
                <div class="caixa-nome-produto">
                    <h1 id="nomeProduto" class="nome-detalhe"><?php echo htmlspecialchars($produto["nome"]); ?> Ju'Khlo Beauty</h1>
                </div>

                <div class="caixa-compra-produto">
                    <div class="bloco-precos">
                        <p class="linha-preco-atual">
                            <?php if ($desconto > 0): ?>
                                <span id="descontoProduto" class="tag-desconto">-<?php echo $desconto; ?>%</span>
                            <?php endif; ?>
                            <span id="precoAtual" class="preco-atual">R$ <?php echo number_format($precoAtual, 2, ",", "."); ?></span>
                        </p>

                        <?php if ($desconto > 0): ?>
                            <p id="linhaPrecoOriginal" class="linha-preco-original">
                                De: <s id="precoOriginal">R$ <?php echo number_format($precoOriginal, 2, ",", "."); ?></s>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="linha-acao-compra">
                        <p id="parcelamentoProduto" class="texto-parcelamento">
                            Em até 6x de R$ <?php echo number_format($valorParcela, 2, ",", "."); ?> sem juros<br>
                            (total parcelado R$ <?php echo number_format($precoAtual, 2, ",", "."); ?>)
                        </p>

                        <form method="POST" action="produto.php?id=<?php echo $produtoId; ?>">
                            <button type="submit" name="adicionar_carrinho" id="btnAdicionarCarrinho" class="btn-adicionar-carrinho">
                                <img src="imagens/carrinho.webp" alt="Carrinho" class="icone-btn-carrinho">
                                <span class="texto-btn-carrinho">Adicionar ao<br>carrinho</span>
                                <span class="contador-btn-carrinho">+ <span id="qtdAdicionada"><?php echo $qtdNoCarrinho; ?></span></span>
                            </button>
                        </form>
                    </div>

                    <p id="mensagemAdicionado" class="mensagem-adicionado" style="color: <?php echo $corMensagemProduto; ?>;"><?php echo htmlspecialchars($mensagemAdicionado); ?></p>
                </div>
            </div>
        </section>

        <section id="avaliacoes" class="caixa-avaliacoes">
            <div class="topo-avaliacoes">
                <h2 class="titulo-avaliacoes">Avaliações:</h2>
                <?php if ($totalAvaliacoes > 0): ?>
                    <div class="resumo-nota-produto">
                        <span class="estrelas-resumo">&#9733;</span>
                        <strong><?php echo number_format($mediaEstrelas, 1, ",", "."); ?></strong>
                        <span class="contagem-avaliacoes">(<?php echo $totalAvaliacoes; ?> avaliação<?php echo $totalAvaliacoes > 1 ? "ões" : ""; ?>)</span>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($mensagemAvaliacao !== ""): ?>
                <p class="mensagem-avaliacao" style="color: <?php echo $corMensagemAvaliacao; ?>;"><?php echo htmlspecialchars($mensagemAvaliacao); ?></p>
            <?php endif; ?>

            <div class="bloco-nova-avaliacao">
                <?php if ($usuarioLogadoId <= 0): ?>
                    <p class="aviso-login-avaliacao">
                        Quer avaliar este produto? <a href="index.php" class="link-login-avaliacao">Faça login na sua conta</a> para deixar sua nota e comentário.
                    </p>
                <?php elseif ($usuarioJaAvaliou): ?>
                    <p class="aviso-ja-avaliou">
                        Você já publicou uma avaliação para este produto com a conta <strong><?php echo htmlspecialchars($nomeUsuarioLogado); ?></strong>.
                    </p>
                <?php else: ?>
                    <form id="formAvaliacao" class="form-avaliacao" method="POST" action="produto.php?id=<?php echo $produtoId; ?>">
                        <input type="hidden" name="enviar_avaliacao" value="1">
                        <input type="hidden" id="inputEstrelas" name="estrelas" value="5">

                        <div class="cabecalho-form-avaliacao">
                            <span class="identificacao-avaliador">Avaliando como: <strong><?php echo htmlspecialchars($nomeUsuarioLogado); ?></strong></span>

                            <div class="seletor-estrelas" id="seletorEstrelas" aria-label="Selecione a nota de 1 a 5 estrelas">
                                <button type="button" class="btn-estrela ativa" data-valor="1" title="1 estrela">&#9733;</button>
                                <button type="button" class="btn-estrela ativa" data-valor="2" title="2 estrelas">&#9733;</button>
                                <button type="button" class="btn-estrela ativa" data-valor="3" title="3 estrelas">&#9733;</button>
                                <button type="button" class="btn-estrela ativa" data-valor="4" title="4 estrelas">&#9733;</button>
                                <button type="button" class="btn-estrela ativa" data-valor="5" title="5 estrelas">&#9733;</button>
                                <span id="textoNotaSelecionada" class="texto-nota-selecionada">5 estrelas (Excelente)</span>
                            </div>
                        </div>

                        <label for="campoComentario" class="label-comentario">Seu comentário:</label>
                        <textarea id="campoComentario" name="comentario" class="campo-comentario" rows="3" placeholder="Conte o que achou deste produto..." required></textarea>

                        <div class="acoes-form-avaliacao">
                            <button type="submit" class="btn-enviar-avaliacao">PUBLICAR AVALIAÇÃO</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>

            <div id="listaAvaliacoes" class="lista-avaliacoes">
                <?php if ($totalAvaliacoes > 0): ?>
                    <?php foreach ($avaliacoes as $avaliacao): ?>
                        <?php
                        $notaAv = max(1, min(5, (int)$avaliacao["estrelas"]));
                        $estrelasVazias = 5 - $notaAv;
                        ?>
                        <div class="item-avaliacao">
                            <img src="imagens/perfil.png" alt="<?php echo htmlspecialchars($avaliacao["nome_exibicao"]); ?>" class="icone-usuario">
                            <div class="conteudo-avaliacao">
                                <div class="topo-item-avaliacao">
                                    <h3 class="nome-avaliador"><?php echo htmlspecialchars($avaliacao["nome_exibicao"]); ?></h3>
                                    <span class="nota-numerica"><?php echo $notaAv; ?>/5</span>
                                </div>
                                <div class="linha-comentario">
                                    <span class="estrelas" aria-label="Nota <?php echo $notaAv; ?> de 5"><?php echo str_repeat("&#9733;", $notaAv); ?><span class="estrelas-vazias"><?php echo str_repeat("&#9734;", $estrelasVazias); ?></span></span>
                                    <p class="texto-comentario">"<?php echo htmlspecialchars($avaliacao["comentario"]); ?>"</p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="texto-comentario">Este produto ainda não possui avaliações. Seja a primeira pessoa a avaliar!</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <script src="js/script.js"></script>
    <script src="js/produto.js"></script>
</body>
</html>
