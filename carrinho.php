<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

include "includes\conecta.php";

$usuarioId = (int)$_SESSION["usuario_id"];
$pedidoFinalizado = "";
$mensagemCarrinho = "";

if (isset($_SESSION["pedido_finalizado"])) {
    $pedidoFinalizado = $_SESSION["pedido_finalizado"];
    unset($_SESSION["pedido_finalizado"]);
}

if (isset($_SESSION["mensagem_carrinho"])) {
    $mensagemCarrinho = $_SESSION["mensagem_carrinho"];
    unset($_SESSION["mensagem_carrinho"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $acao = $_POST["acao"] ?? "";

    if ($acao == "aumentar") {
        $carrinhoId = (int)($_POST["carrinho_id"] ?? 0);

        $sqlBusca = "SELECT c.quantidade, p.quantidade AS estoque
                     FROM carrinho c
                     INNER JOIN produtos p ON c.produto_id = p.id
                     WHERE c.id = ? AND c.usuario_id = ?";
        $stmtBusca = mysqli_prepare($conexao, $sqlBusca);
        mysqli_stmt_bind_param($stmtBusca, "ii", $carrinhoId, $usuarioId);
        mysqli_stmt_execute($stmtBusca);
        $resBusca = mysqli_stmt_get_result($stmtBusca);

        if ($resBusca && ($item = mysqli_fetch_assoc($resBusca))) {
            if ((int)$item["quantidade"] < (int)$item["estoque"]) {
                $novaQtd = (int)$item["quantidade"] + 1;
                $sqlUpd = "UPDATE carrinho SET quantidade = ? WHERE id = ? AND usuario_id = ?";
                $stmtUpd = mysqli_prepare($conexao, $sqlUpd);
                mysqli_stmt_bind_param($stmtUpd, "iii", $novaQtd, $carrinhoId, $usuarioId);
                mysqli_stmt_execute($stmtUpd);
                mysqli_stmt_close($stmtUpd);
            } else {
                $_SESSION["mensagem_carrinho"] = "Quantidade máxima em estoque atingida para este produto.";
            }
        }
        mysqli_stmt_close($stmtBusca);

        mysqli_close($conexao);
        header("Location: carrinho.php");
        exit;
    } elseif ($acao == "diminuir") {
        $carrinhoId = (int)($_POST["carrinho_id"] ?? 0);

        $sqlUpd = "UPDATE carrinho SET quantidade = quantidade - 1 WHERE id = ? AND usuario_id = ? AND quantidade > 1";
        $stmtUpd = mysqli_prepare($conexao, $sqlUpd);
        mysqli_stmt_bind_param($stmtUpd, "ii", $carrinhoId, $usuarioId);
        mysqli_stmt_execute($stmtUpd);
        mysqli_stmt_close($stmtUpd);

        mysqli_close($conexao);
        header("Location: carrinho.php");
        exit;
    } elseif ($acao == "remover") {
        $carrinhoId = (int)($_POST["carrinho_id"] ?? 0);

        if ($carrinhoId > 0) {
            $sqlDelItem = "DELETE FROM carrinho WHERE id = ? AND usuario_id = ?";
            $stmtDelItem = mysqli_prepare($conexao, $sqlDelItem);
            mysqli_stmt_bind_param($stmtDelItem, "ii", $carrinhoId, $usuarioId);
            mysqli_stmt_execute($stmtDelItem);
            mysqli_stmt_close($stmtDelItem);
        }

        mysqli_close($conexao);
        header("Location: carrinho.php");
        exit;
    } elseif ($acao == "limpar") {
        $sqlDel = "DELETE FROM carrinho WHERE usuario_id = ?";
        $stmtDel = mysqli_prepare($conexao, $sqlDel);
        mysqli_stmt_bind_param($stmtDel, "i", $usuarioId);
        mysqli_stmt_execute($stmtDel);
        mysqli_stmt_close($stmtDel);

        mysqli_close($conexao);
        header("Location: carrinho.php");
        exit;
    } elseif ($acao == "finalizar") {
        $selecionadosTexto = trim($_POST["selecionados"] ?? "");
        $codigoCupom = strtoupper(trim($_POST["cupom"] ?? ""));
        $idsSelecionados = [];

        if ($selecionadosTexto !== "") {
            $partes = explode(",", $selecionadosTexto);
            foreach ($partes as $parte) {
                $idNum = (int)$parte;
                if ($idNum > 0) {
                    $idsSelecionados[] = $idNum;
                }
            }
        }

        if (count($idsSelecionados) > 0) {
            $itensParaComprar = [];
            $subtotalComDesconto = 0;
            $erroEstoque = "";

            foreach ($idsSelecionados as $carId) {
                $sqlItem = "SELECT c.id AS carrinho_id, c.produto_id, c.quantidade, p.nome, p.preco, p.desconto, p.quantidade AS estoque
                            FROM carrinho c
                            INNER JOIN produtos p ON c.produto_id = p.id
                            WHERE c.id = ? AND c.usuario_id = ?";
                $stmtItem = mysqli_prepare($conexao, $sqlItem);
                mysqli_stmt_bind_param($stmtItem, "ii", $carId, $usuarioId);
                mysqli_stmt_execute($stmtItem);
                $resItem = mysqli_stmt_get_result($stmtItem);

                if ($resItem && ($rowItem = mysqli_fetch_assoc($resItem))) {
                    if ((int)$rowItem["estoque"] < (int)$rowItem["quantidade"]) {
                        $erroEstoque = 'Estoque insuficiente para "' . $rowItem["nome"] . '" (disponível: ' . (int)$rowItem["estoque"] . ').';
                    } else {
                        $precoUnitario = (float)$rowItem["preco"];
                        $descPercent = (int)$rowItem["desconto"];
                        $precoComDesconto = $descPercent > 0 ? ($precoUnitario - ($precoUnitario * $descPercent / 100)) : $precoUnitario;
                        $rowItem["valor_com_desconto"] = $precoComDesconto * (int)$rowItem["quantidade"];
                        $itensParaComprar[] = $rowItem;
                        $subtotalComDesconto += $rowItem["valor_com_desconto"];
                    }
                }

                mysqli_stmt_close($stmtItem);
            }

            if ($erroEstoque !== "") {
                $_SESSION["mensagem_carrinho"] = $erroEstoque;
            } elseif (count($itensParaComprar) > 0) {
                $descontoCupom = 0;
                $cupomValido = "";

                if ($codigoCupom == "JU20") {
                    $descontoCupom = 20.00;
                    $cupomValido = "JU20";
                } elseif ($codigoCupom == "KHLO10") {
                    $descontoCupom = 10.00;
                    $cupomValido = "KHLO10";
                } elseif ($codigoCupom == "BEMVINDO70") {
                    $descontoCupom = $subtotalComDesconto * 0.70;
                    $cupomValido = "BEMVINDO70";
                }

                $numeroPedido = (string)rand(100000, 999999);
                $dataPedido = date("Y-m-d");
                $itensGravados = 0;

                foreach ($itensParaComprar as $item) {
                    $valorBase = (float)$item["valor_com_desconto"];
                    $proporcao = $subtotalComDesconto > 0 ? ($valorBase / $subtotalComDesconto) : 0;
                    $valorFinalItem = $valorBase - ($descontoCupom * $proporcao);

                    if ($valorFinalItem < 0) {
                        $valorFinalItem = 0;
                    }

                    // Insere o pedido no banco
                    $sqlInsPed = "INSERT INTO pedidos (numero_pedido, usuario_id, produto_id, quantidade, valor_total, cupom, data_pedido, status)
                                  VALUES (?, ?, ?, ?, ?, ?, ?, 'ativo')";
                    $stmtInsPed = mysqli_prepare($conexao, $sqlInsPed);

                    if ($stmtInsPed) {
                        $prodIdItem = (int)$item["produto_id"];
                        $qtdItem = (int)$item["quantidade"];
                        mysqli_stmt_bind_param(
                            $stmtInsPed,
                            "siiidss",
                            $numeroPedido,
                            $usuarioId,
                            $prodIdItem,
                            $qtdItem,
                            $valorFinalItem,
                            $cupomValido,
                            $dataPedido
                        );

                        if (mysqli_stmt_execute($stmtInsPed)) {
                            $itensGravados++;

                            // Atualiza o estoque do produto
                            $sqlEstoque = "UPDATE produtos SET quantidade = GREATEST(quantidade - ?, 0) WHERE id = ?";
                            $stmtEstoque = mysqli_prepare($conexao, $sqlEstoque);
                            mysqli_stmt_bind_param($stmtEstoque, "ii", $qtdItem, $prodIdItem);
                            mysqli_stmt_execute($stmtEstoque);
                            mysqli_stmt_close($stmtEstoque);

                            // Remove o item comprado do carrinho
                            $carIdItem = (int)$item["carrinho_id"];
                            $sqlDelCar = "DELETE FROM carrinho WHERE id = ? AND usuario_id = ?";
                            $stmtDelCar = mysqli_prepare($conexao, $sqlDelCar);
                            mysqli_stmt_bind_param($stmtDelCar, "ii", $carIdItem, $usuarioId);
                            mysqli_stmt_execute($stmtDelCar);
                            mysqli_stmt_close($stmtDelCar);
                        }

                        mysqli_stmt_close($stmtInsPed);
                    }
                }

                if ($itensGravados > 0) {
                    $_SESSION["pedido_finalizado"] = $numeroPedido;
                } else {
                    $_SESSION["mensagem_carrinho"] = "Não foi possível gravar o pedido no banco de dados.";
                }
            }
        }

        mysqli_close($conexao);
        header("Location: carrinho.php");
        exit;
    }
}

// Consulta os itens atuais do carrinho do usuário logado
$itensCarrinho = [];
$sqlListar = "SELECT c.id AS carrinho_id, c.quantidade, p.id AS produto_id, p.nome, p.preco, p.desconto, p.imagem
              FROM carrinho c
              INNER JOIN produtos p ON c.produto_id = p.id
              WHERE c.usuario_id = ?
              ORDER BY c.id ASC";
$stmtListar = mysqli_prepare($conexao, $sqlListar);
mysqli_stmt_bind_param($stmtListar, "i", $usuarioId);
mysqli_stmt_execute($stmtListar);
$resListar = mysqli_stmt_get_result($stmtListar);

if ($resListar) {
    while ($row = mysqli_fetch_assoc($resListar)) {
        $itensCarrinho[] = $row;
    }
}

mysqli_stmt_close($stmtListar);
mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ju'Khlo Beauty - Carrinho</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="stylesheet" href="css/carrinho.css">
</head>
<body>

    <?php include "topo.php"; ?>

    <main class="conteudo-carrinho">
        <section class="coluna-esquerda">
            <div class="caixa-produtos">
                <div class="topo-produtos">
                    <h1 class="titulo-produtos">PRODUTOS:</h1>

                    <button type="button" id="btnLixeira" class="btn-lixeira" title="Remover todos os produtos">
                        <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                            <path d="M10 11v6"></path>
                            <path d="M14 11v6"></path>
                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                        </svg>
                    </button>
                </div>

                <?php if ($mensagemCarrinho !== ""): ?>
                    <p class="mensagem-erro-carrinho"><?php echo htmlspecialchars($mensagemCarrinho); ?></p>
                <?php endif; ?>

                <div id="listaProdutosCarrinho" class="lista-produtos">
                    <?php if (count($itensCarrinho) == 0): ?>
                        <p class="carrinho-vazio">Nenhum produto no carrinho.</p>
                    <?php else: ?>
                        <?php foreach ($itensCarrinho as $item): ?>
                            <div class="item-produto" data-id="<?php echo $item["carrinho_id"]; ?>" data-preco="<?php echo $item["preco"]; ?>" data-desconto="<?php echo (int)$item["desconto"]; ?>" data-quantidade="<?php echo $item["quantidade"]; ?>">
                                <button type="button" class="bolinha-selecao selecionado"></button>

                                <img src="<?php echo htmlspecialchars($item["imagem"]); ?>" alt="<?php echo htmlspecialchars($item["nome"]); ?>" class="foto-produto">

                                <div class="info-produto">
                                    <h2 class="nome-produto"><?php echo htmlspecialchars(mb_strtoupper($item["nome"], "UTF-8")); ?></h2>
                                    <p class="texto-qnt">Qnt:<?php echo (int)$item["quantidade"]; ?></p>

                                    <div class="linha-controles-item">
                                        <div class="controle-quantidade">
                                            <span class="detalhe-pilula">&#10045;</span>

                                            <form method="POST" action="carrinho.php" style="display: inline;">
                                                <input type="hidden" name="acao" value="diminuir">
                                                <input type="hidden" name="carrinho_id" value="<?php echo $item["carrinho_id"]; ?>">
                                                <button type="submit" class="btn-qnt">-</button>
                                            </form>

                                            <span class="numero-qnt"><?php echo (int)$item["quantidade"]; ?></span>

                                            <form method="POST" action="carrinho.php" style="display: inline;">
                                                <input type="hidden" name="acao" value="aumentar">
                                                <input type="hidden" name="carrinho_id" value="<?php echo $item["carrinho_id"]; ?>">
                                                <button type="submit" class="btn-qnt">+</button>
                                            </form>

                                            <span class="detalhe-pilula">&#10045;</span>
                                        </div>

                                        <form method="POST" action="carrinho.php" style="display: inline;">
                                            <input type="hidden" name="acao" value="remover">
                                            <input type="hidden" name="carrinho_id" value="<?php echo $item["carrinho_id"]; ?>">
                                            <button type="submit" class="btn-remover-item">Remover</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="caixa-cupom">
                <label for="inputCupom" class="titulo-cupom">INSIRA CUPOM DE DESCONTO:</label>

                <div class="campo-cupom-pilula">
                    <span class="detalhe-pilula">&#10045;</span>
                    <input type="text" id="inputCupom" placeholder="Ex.: JU20">
                    <span class="detalhe-pilula">&#10045;</span>
                </div>

                <p id="statusCupom" class="status-cupom"></p>
            </div>
        </section>

        <aside class="coluna-direita">
            <div class="caixa-resumo">
                <h2 class="titulo-resumo">RESUMO DA COMPRA:</h2>

                <div class="linhas-resumo">
                    <p>SubTotal: <span id="valorSubtotal">R$ 00,00</span></p>
                    <p>Desconto: - <span id="valorDesconto">R$ 00,00</span></p>
                    <p>Cupom: - <span id="valorCupom">R$ 00,00</span></p>
                    <p>Frete: + <span id="valorFrete">R$ 00,00</span></p>
                </div>

                <p class="linha-total">Total: <span id="valorTotal">R$ 00,00</span></p>
            </div>

            <form id="formFinalizarPedido" method="POST" action="carrinho.php">
                <input type="hidden" name="acao" value="finalizar">
                <input type="hidden" name="selecionados" id="inputSelecionados">
                <input type="hidden" name="cupom" id="inputCupomEnvio">
                <button type="button" id="btnFinalizar" class="btn-acao btn-finalizar">FINALIZAR</button>
            </form>

            <button type="button" id="btnCancelar" class="btn-acao btn-cancelar">CANCELAR</button>
        </aside>
    </main>

    <div id="modalPedido" class="fundo-modal" <?php if ($pedidoFinalizado !== "") { echo 'style="display: flex;"'; } ?>>
        <div class="caixa-modal">
            <p id="textoModalPedido" class="texto-modal">
                <?php
                if ($pedidoFinalizado !== "") {
                    echo "Pedido número " . htmlspecialchars($pedidoFinalizado) . " efetuado com sucesso!";
                }
                ?>
            </p>
            <div class="botoes-modal">
                <a href="pedidos.php" class="btn-modal-verde">MEUS PEDIDOS</a>
                <button type="button" id="btnFecharModalPedido" class="btn-modal-neutro">FECHAR</button>
            </div>
        </div>
    </div>

    <div id="modalLixeira" class="fundo-modal">
        <div class="caixa-modal">
            <p class="texto-modal">Tem certeza de que deseja remover todos os produtos do carrinho?</p>
            <div class="botoes-modal">
                <form method="POST" action="carrinho.php" style="display: inline;">
                    <input type="hidden" name="acao" value="limpar">
                    <button type="submit" id="btnConfirmarLixeira" class="btn-modal-vermelho">SIM, REMOVER</button>
                </form>
                <button type="button" id="btnCancelarLixeira" class="btn-modal-neutro">CANCELAR</button>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script src="js/carrinho.js"></script>
</body>
</html>
