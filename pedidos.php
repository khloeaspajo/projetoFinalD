<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

include "includes\conecta.php";

$usuarioId = (int)$_SESSION["usuario_id"];
$isAdmin = isset($_SESSION["admin"]) && $_SESSION["admin"] === true;

$mensagemPedidos = "";
$corMensagemPedidos = "#008a45";

if (isset($_SESSION["mensagem_pedidos"])) {
    $mensagemPedidos = $_SESSION["mensagem_pedidos"];
    $corMensagemPedidos = $_SESSION["cor_mensagem_pedidos"] ?? "#008a45";
    unset($_SESSION["mensagem_pedidos"]);
    unset($_SESSION["cor_mensagem_pedidos"]);
}

// Processa o cancelamento de um pedido (sem apagar registros do banco)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["cancelar_pedido_id"])) {
    $pedidoId = (int)$_POST["cancelar_pedido_id"];

    if ($isAdmin) {
        $sqlBusca = "SELECT produto_id, quantidade FROM pedidos WHERE id = ? AND status != 'cancelado'";
        $stmtBusca = mysqli_prepare($conexao, $sqlBusca);
        mysqli_stmt_bind_param($stmtBusca, "i", $pedidoId);
    } else {
        $sqlBusca = "SELECT produto_id, quantidade FROM pedidos WHERE id = ? AND usuario_id = ? AND status != 'cancelado'";
        $stmtBusca = mysqli_prepare($conexao, $sqlBusca);
        mysqli_stmt_bind_param($stmtBusca, "ii", $pedidoId, $usuarioId);
    }

    if ($stmtBusca) {
        mysqli_stmt_execute($stmtBusca);
        $resBusca = mysqli_stmt_get_result($stmtBusca);

        if ($resBusca && ($pedido = mysqli_fetch_assoc($resBusca))) {
            mysqli_stmt_close($stmtBusca);

            if ($isAdmin) {
                $sqlCancela = "UPDATE pedidos SET status = 'cancelado' WHERE id = ?";
                $stmtCancela = mysqli_prepare($conexao, $sqlCancela);
                mysqli_stmt_bind_param($stmtCancela, "i", $pedidoId);
            } else {
                $sqlCancela = "UPDATE pedidos SET status = 'cancelado' WHERE id = ? AND usuario_id = ?";
                $stmtCancela = mysqli_prepare($conexao, $sqlCancela);
                mysqli_stmt_bind_param($stmtCancela, "ii", $pedidoId, $usuarioId);
            }

            if ($stmtCancela && mysqli_stmt_execute($stmtCancela)) {
                $sqlEstoque = "UPDATE produtos SET quantidade = quantidade + ? WHERE id = ?";
                $stmtEstoque = mysqli_prepare($conexao, $sqlEstoque);
                mysqli_stmt_bind_param($stmtEstoque, "ii", $pedido["quantidade"], $pedido["produto_id"]);
                mysqli_stmt_execute($stmtEstoque);
                mysqli_stmt_close($stmtEstoque);

                $_SESSION["mensagem_pedidos"] = "Pedido cancelado e produto devolvido ao estoque.";
                $_SESSION["cor_mensagem_pedidos"] = "#008a45";
            } else {
                $_SESSION["mensagem_pedidos"] = "Erro ao cancelar o pedido.";
                $_SESSION["cor_mensagem_pedidos"] = "#a52222";
            }

            if ($stmtCancela) {
                mysqli_stmt_close($stmtCancela);
            }
        } else {
            mysqli_stmt_close($stmtBusca);
        }
    }

    mysqli_close($conexao);
    header("Location: pedidos.php");
    exit;
}

// Consulta os pedidos no banco
$pedidos = [];

if ($isAdmin) {
    $sqlListar = "SELECT pe.id, pe.numero_pedido, pe.quantidade, pe.valor_total, pe.cupom, pe.data_pedido, pe.status,
                         p.nome AS produto_nome, p.imagem AS produto_imagem,
                         u.nome AS cliente_nome, u.email AS cliente_email, u.telefone AS cliente_telefone, u.endereco AS cliente_endereco
                  FROM pedidos pe
                  INNER JOIN produtos p ON pe.produto_id = p.id
                  INNER JOIN usuarios u ON pe.usuario_id = u.id
                  ORDER BY pe.id DESC";
    $stmtListar = mysqli_prepare($conexao, $sqlListar);
} else {
    $sqlListar = "SELECT pe.id, pe.numero_pedido, pe.quantidade, pe.valor_total, pe.cupom, pe.data_pedido, pe.status,
                         p.nome AS produto_nome, p.imagem AS produto_imagem
                  FROM pedidos pe
                  INNER JOIN produtos p ON pe.produto_id = p.id
                  WHERE pe.usuario_id = ?
                  ORDER BY pe.id DESC";
    $stmtListar = mysqli_prepare($conexao, $sqlListar);
    if ($stmtListar) {
        mysqli_stmt_bind_param($stmtListar, "i", $usuarioId);
    }
}

if ($stmtListar) {
    mysqli_stmt_execute($stmtListar);
    $resListar = mysqli_stmt_get_result($stmtListar);

    if ($resListar) {
        while ($row = mysqli_fetch_assoc($resListar)) {
            $pedidos[] = $row;
        }
    }

    mysqli_stmt_close($stmtListar);
}

mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ju'Khlo Beauty - <?php echo $isAdmin ? "Pedidos da Loja" : "Meus Pedidos"; ?></title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="stylesheet" href="css/pedidos.css">
</head>
<body>

    <?php include "topo.php"; ?>

    <main class="conteudo-pedidos">
        <div class="topo-pagina-pedidos">
            <h1 class="titulo-pagina-pedidos"><?php echo $isAdmin ? "PEDIDOS DA LOJA:" : "MEUS PEDIDOS:"; ?></h1>

            <div class="acoes-topo-pedidos">
                <?php if ($isAdmin): ?>
                    <a href="admin.php" class="btn-nav-pedidos">Voltar ao Painel</a>
                <?php else: ?>
                    <a href="produtos.php" class="btn-nav-pedidos">Ver Produtos</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($mensagemPedidos !== ""): ?>
            <p class="mensagem-pedidos" style="color: <?php echo $corMensagemPedidos; ?>;"><?php echo htmlspecialchars($mensagemPedidos); ?></p>
        <?php endif; ?>

        <section id="listaPedidos" class="lista-pedidos">
            <?php if (count($pedidos) == 0): ?>
                <p class="pedidos-vazios">
                    <?php
                    if ($isAdmin) {
                        echo "Nenhum pedido registrado até o momento.";
                    } else {
                        echo "Você ainda não possui pedidos registrados.";
                    }
                    ?>
                </p>
            <?php else: ?>
                <?php foreach ($pedidos as $pedido): ?>
                    <div class="card-pedido">
                        <div class="caixa-img-pedido">
                            <img src="<?php echo htmlspecialchars($pedido["produto_imagem"]); ?>" alt="<?php echo htmlspecialchars($pedido["produto_nome"]); ?>" class="img-pedido">
                        </div>

                        <div class="area-info-pedido">
                            <div class="topo-pedido">
                                <div class="lista-dados-pedido">
                                    <p class="dado-pedido"><?php echo htmlspecialchars(mb_strtoupper($pedido["produto_nome"], "UTF-8")); ?> (x<?php echo (int)$pedido["quantidade"]; ?>)</p>
                                    <p class="dado-pedido">R$ <?php echo number_format($pedido["valor_total"], 2, ",", "."); ?></p>
                                    <p class="dado-pedido"><?php echo date("d/m/Y", strtotime($pedido["data_pedido"])); ?></p>
                                    <?php if (!empty($pedido["cupom"])): ?>
                                        <p class="info-extra-pedido">Cupom aplicado: <strong><?php echo htmlspecialchars($pedido["cupom"]); ?></strong></p>
                                    <?php endif; ?>
                                </div>

                                <p class="numero-pedido">PEDIDO: #<?php echo htmlspecialchars($pedido["numero_pedido"]); ?></p>
                            </div>

                            <?php if ($isAdmin): ?>
                                <div class="dados-cliente-pedido">
                                    <p><strong>Cliente:</strong> <?php echo htmlspecialchars($pedido["cliente_nome"]); ?> (<?php echo htmlspecialchars($pedido["cliente_email"]); ?>)</p>
                                    <p><strong>Telefone:</strong> <?php echo htmlspecialchars($pedido["cliente_telefone"]); ?> | <strong>Endereço:</strong> <?php echo htmlspecialchars($pedido["cliente_endereco"] !== "" ? $pedido["cliente_endereco"] : "Não informado"); ?></p>
                                </div>
                            <?php endif; ?>

                            <div class="area-acoes-pedido">
                                <?php if ($pedido["status"] === "cancelado"): ?>
                                    <span class="aviso-pedido-cancelado">Pedido cancelado</span>
                                <?php else: ?>
                                    <form method="POST" action="pedidos.php" onsubmit="return confirm('Deseja cancelar o pedido #<?php echo htmlspecialchars($pedido["numero_pedido"]); ?>?');">
                                        <input type="hidden" name="cancelar_pedido_id" value="<?php echo (int)$pedido["id"]; ?>">
                                        <button type="submit" class="btn-cancelar-pedido">CANCELAR</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
