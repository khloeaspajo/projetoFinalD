<?php
$valorBuscaTopo = isset($busca) ? $busca : "";
$usuarioLogadoTopo = isset($_SESSION["usuario_id"]);
$isAdminTopo = isset($_SESSION["admin"]) && $_SESSION["admin"] === true;
$nomeUsuarioTopo = isset($_SESSION["nome"]) ? $_SESSION["nome"] : "";
?>
<header class="barra-topo">
    <div class="area-logo-menu" id="areaLogoMenu">
        <button type="button" id="btnLogoMenu" class="btn-logo-menu" aria-expanded="false" aria-controls="menuLogoDropdown" title="Abrir menu de navegação">
            <img src="imagens/logo.jpg" alt="Ju'Khlo Beauty" class="logo-marca">
            <span class="indicador-menu-logo">
                <?php
                if ($isAdminTopo) {
                    echo "ADMIN &#9662;";
                } elseif ($usuarioLogadoTopo) {
                    echo "MENU &#9662;";
                } else {
                    echo "CONTA &#9662;";
                }
                ?>
            </span>
        </button>

        <nav id="menuLogoDropdown" class="menu-logo-dropdown" style="display: none;">
            <?php if ($isAdminTopo): ?>
                <div class="cabecalho-dropdown">
                    <span class="titulo-dropdown">Painel do Administrador</span>
                    <span class="subtitulo-dropdown"><?php echo htmlspecialchars($nomeUsuarioTopo); ?></span>
                </div>
                <a href="admin.php" class="item-dropdown">Painel Administrativo</a>
                <a href="admin.php#secaoProdutos" class="item-dropdown">Gerenciar Produtos</a>
                <a href="admin.php#secaoAdicionar" class="item-dropdown">Adicionar Produto</a>
                <a href="editarProdutos.php" class="item-dropdown">Editar Produtos</a>
                <a href="pedidos.php" class="item-dropdown">Visualizar Pedidos</a>
                <div class="divisor-dropdown"></div>
                <a href="inicio.php" class="item-dropdown">Início da Loja</a>
                <a href="produtos.php" class="item-dropdown">Catálogo de Produtos</a>
                <a href="carrinho.php" class="item-dropdown">Carrinho</a>
                <a href="perfil.php" class="item-dropdown">Meu Perfil</a>
                <div class="divisor-dropdown"></div>
                <a href="sair.php" class="item-dropdown item-dropdown-sair">Sair da Conta</a>
            <?php elseif ($usuarioLogadoTopo): ?>
                <div class="cabecalho-dropdown">
                    <span class="titulo-dropdown">Minha Conta</span>
                    <span class="subtitulo-dropdown"><?php echo htmlspecialchars($nomeUsuarioTopo); ?></span>
                </div>
                <a href="inicio.php" class="item-dropdown">Página Inicial</a>
                <a href="produtos.php" class="item-dropdown">Produtos</a>
                <a href="carrinho.php" class="item-dropdown">Meu Carrinho</a>
                <a href="pedidos.php" class="item-dropdown">Meus Pedidos</a>
                <a href="perfil.php" class="item-dropdown">Meu Perfil</a>
                <div class="divisor-dropdown"></div>
                <a href="sair.php" class="item-dropdown item-dropdown-sair">Sair da Conta</a>
            <?php else: ?>
                <div class="cabecalho-dropdown">
                    <span class="titulo-dropdown">Ju'Khlo Beauty</span>
                    <span class="subtitulo-dropdown">Visitante</span>
                </div>
                <a href="inicio.php" class="item-dropdown">Página Inicial</a>
                <a href="produtos.php" class="item-dropdown">Produtos</a>
                <div class="divisor-dropdown"></div>
                <a href="index.php" class="item-dropdown">Entrar (Login)</a>
                <a href="cadastro.php" class="item-dropdown">Criar Conta</a>
            <?php endif; ?>
        </nav>
    </div>

    <form action="produtos.php" method="GET" class="barra-pesquisa">
        <span class="icone-lupa">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#000000" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7"></circle>
                <line x1="16.5" y1="16.5" x2="21" y2="21"></line>
            </svg>
        </span>

        <input type="text" id="campoPesquisa" name="busca" value="<?php echo htmlspecialchars($valorBuscaTopo); ?>" placeholder="Buscar produtos...">

        <button type="button" id="btnLimparPesquisa" class="btn-limpar">&times;</button>
    </form>

    <nav class="menu-navegacao">
        <a href="produtos.php" class="link-nav">PRODUTOS</a>
        <a href="carrinho.php" class="link-nav">CARRINHO</a>
    </nav>
</header>
