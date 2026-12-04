<?php
session_start();
include "includes\conecta.php";

$busca = trim($_GET["busca"] ?? "");
$filtro = trim($_GET["filtro"] ?? "");
$produtos = [];
$tituloFiltro = "";

if ($busca !== "") {
    $tituloFiltro = 'Resultados da busca por "' . $busca . '"';
    $termo = "%" . $busca . "%";
    $sql = "SELECT * FROM produtos WHERE nome LIKE ? ORDER BY id ASC";
    $stmt = mysqli_prepare($conexao, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $termo);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        if ($resultado) {
            while ($row = mysqli_fetch_assoc($resultado)) {
                $produtos[] = $row;
            }
        }

        mysqli_stmt_close($stmt);
    }
} elseif ($filtro === "blackfriday") {
    $tituloFiltro = "Black Friday — Produtos em Promoção";
    $sql = "SELECT * FROM produtos WHERE desconto > 0 ORDER BY desconto DESC, id ASC";
    $resultado = mysqli_query($conexao, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while ($row = mysqli_fetch_assoc($resultado)) {
            $produtos[] = $row;
        }
    }
} elseif ($filtro === "desconto") {
    $tituloFiltro = "Produtos com Desconto";
    $sql = "SELECT * FROM produtos WHERE desconto > 0 ORDER BY desconto DESC, id ASC";
    $resultado = mysqli_query($conexao, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while ($row = mysqli_fetch_assoc($resultado)) {
            $produtos[] = $row;
        }
    }
} else {
    $sql = "SELECT * FROM produtos ORDER BY id ASC";
    $resultado = mysqli_query($conexao, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while ($row = mysqli_fetch_assoc($resultado)) {
            $produtos[] = $row;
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
    <title>Ju'Khlo Beauty - Produtos</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="stylesheet" href="css/produtos.css">
</head>
<body>

    <?php include "topo.php"; ?>

    <main class="conteudo-produtos">
        <?php if ($tituloFiltro !== ""): ?>
            <div class="faixa-filtro-catalogo">
                <div class="info-filtro-catalogo">
                    <h1 class="titulo-filtro-catalogo"><?php echo htmlspecialchars($tituloFiltro); ?></h1>
                    <span class="contador-filtro-catalogo"><?php echo count($produtos); ?> produto(s) encontrado(s)</span>
                </div>
                <a href="produtos.php" class="btn-ver-todos">Ver todos os produtos</a>
            </div>
        <?php endif; ?>

        <section class="grade-catalogo">
            <?php if (count($produtos) > 0): ?>
                <?php foreach ($produtos as $produto): ?>
                    <?php
                    $precoOrig = (float)$produto["preco"];
                    $descProd = (int)$produto["desconto"];
                    $precoFinal = $descProd > 0 ? ($precoOrig - ($precoOrig * $descProd / 100)) : $precoOrig;
                    ?>
                    <a href="produto.php?id=<?php echo $produto["id"]; ?>" class="card-produto">
                        <?php if ($descProd > 0): ?>
                            <span class="selo-desconto-card">-<?php echo $descProd; ?>%</span>
                        <?php endif; ?>
                        <img src="<?php echo htmlspecialchars($produto["imagem"]); ?>" alt="<?php echo htmlspecialchars($produto["nome"]); ?>" class="img-produto">
                        <div class="info-card">
                            <h2 class="nome-card"><?php echo htmlspecialchars($produto["nome"]); ?></h2>
                            <?php if ($descProd > 0): ?>
                                <p class="preco-antigo-card">De R$ <?php echo number_format($precoOrig, 2, ",", "."); ?></p>
                            <?php endif; ?>
                            <p class="preco-card">R$ <?php echo number_format($precoFinal, 2, ",", "."); ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="catalogo-vazio">Nenhum produto encontrado.</p>
            <?php endif; ?>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
