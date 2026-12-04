<?php
session_start();
include "includes\conecta.php";

function buscarLinkProduto($conexao, $termo, $fallback) {
    $sql = "SELECT id FROM produtos WHERE nome LIKE ? ORDER BY id ASC LIMIT 1";
    $stmt = mysqli_prepare($conexao, $sql);
    if ($stmt) {
        $param = "%" . $termo . "%";
        mysqli_stmt_bind_param($stmt, "s", $param);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && ($row = mysqli_fetch_assoc($res))) {
            mysqli_stmt_close($stmt);
            return "produto.php?id=" . (int)$row["id"];
        }
        mysqli_stmt_close($stmt);
    }
    return $fallback;
}

$linkBatom = buscarLinkProduto($conexao, "Batom", "produtos.php?busca=Batom");
$linkPaleta = buscarLinkProduto($conexao, "Paleta", "produtos.php?busca=Paleta");
$linkRimel = buscarLinkProduto($conexao, "Rímel", "produtos.php?busca=Rimel");
$linkBlackFriday = "produtos.php?filtro=blackfriday";
$linkDesconto = "produtos.php?filtro=desconto";
$linkCupons = "carrinho.php";

mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ju'Khlo Beauty - Página Inicial</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="stylesheet" href="css/inicio.css">
</head>
<body>

    <?php include "topo.php"; ?>

    <main class="conteudo-inicio">
        <section class="secao-anuncios">
            <button type="button" id="btnAnterior" class="seta-anuncio" aria-label="Anúncio anterior">&lt;</button>

            <div class="bloco-central-anuncio">
                <div id="caixaAnuncio" class="caixa-anuncio"
                     data-url-black="<?php echo htmlspecialchars($linkBlackFriday); ?>"
                     data-url-batom="<?php echo htmlspecialchars($linkBatom); ?>"
                     data-url-paleta="<?php echo htmlspecialchars($linkPaleta); ?>"
                     data-url-rimel="<?php echo htmlspecialchars($linkRimel); ?>"
                     data-url-cupom="<?php echo htmlspecialchars($linkCupons); ?>">
                    <a id="linkAnuncio" href="<?php echo htmlspecialchars($linkBlackFriday); ?>" class="link-anuncio" title="Clique para ver esta oferta">
                        <img id="imagemAnuncio" src="imagens/anuncioBlack.jpg" alt="Black Friday Ju'Khlo Beauty - Até 50% OFF">
                    </a>
                </div>

                <div class="barra-acao-anuncio">
                    <div id="indicadoresAnuncio" class="indicadores-anuncio"></div>
                    <a id="btnAcaoAnuncio" href="<?php echo htmlspecialchars($linkBlackFriday); ?>" class="btn-acao-anuncio">Ver ofertas da Black Friday</a>
                </div>
            </div>

            <button type="button" id="btnProximo" class="seta-anuncio" aria-label="Próximo anúncio">&gt;</button>
        </section>

        <section class="barra-atalhos-promo" aria-label="Atalhos promocionais">
            <a href="<?php echo htmlspecialchars($linkBlackFriday); ?>" class="btn-atalho-promo btn-atalho-destaque">Black Friday</a>
            <a href="<?php echo htmlspecialchars($linkDesconto); ?>" class="btn-atalho-promo">Descontos</a>
            <a href="<?php echo htmlspecialchars($linkPaleta); ?>" class="btn-atalho-promo">Paleta</a>
            <a href="<?php echo htmlspecialchars($linkRimel); ?>" class="btn-atalho-promo">Rímel</a>
            <a href="<?php echo htmlspecialchars($linkBatom); ?>" class="btn-atalho-promo">Batom</a>
            <a href="<?php echo htmlspecialchars($linkCupons); ?>" class="btn-atalho-promo">Cupons</a>
        </section>

        <section class="secao-beneficios">
            <a href="<?php echo htmlspecialchars($linkCupons); ?>" class="card-beneficio">
                <h2 class="titulo-card">MEIOS DE<br>PAGAMENTOS</h2>
                <img src="imagens/carteira.png" alt="Meios de pagamentos" class="icone-card">
                <p class="texto-card">Pague com segurança e use cupons no carrinho</p>
            </a>

            <a href="<?php echo htmlspecialchars($linkDesconto); ?>" class="card-beneficio">
                <h2 class="titulo-card">OFERTAS E<br>ENTREGA</h2>
                <img src="imagens/frete.png" alt="Entrega" class="icone-card">
                <p class="texto-card">Frete grátis e descontos especiais para todo o Brasil</p>
            </a>

            <a href="produtos.php" class="card-beneficio">
                <h2 class="titulo-card">MAIS VENDIDOS</h2>
                <img src="imagens/compras.png" alt="Mais vendidos" class="icone-card">
                <p class="texto-card">Explore os produtos que são tendência</p>
            </a>
        </section>
    </main>

    <script src="js/script.js"></script>
    <script src="js/inicio.js"></script>
</body>
</html>
