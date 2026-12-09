<?php
require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'Painel - PC Store';
$usuarioNome = $_SESSION['usuario_nome'] ?? null;
require_once __DIR__ . '/../includes/header.php';
?>

    <main>
        <h2>Painel do cliente</h2>
        <?php if ($usuarioNome !== null): ?>
            <p>Bem-vindo, <?= pcstore_h($usuarioNome) ?>!</p>
        <?php else: ?>
            <p>Você pode consultar o catálogo e usar o carrinho sem entrar. Para acessar seu perfil, <a href="login.php">faça login</a>.</p>
        <?php endif; ?>

        <h3>O que você deseja fazer?</h3>
        <ul>
            <li><a class="button-link" href="produtos.php">Consultar produtos e preços</a></li>
            <li><a class="button-link" href="contatos.php">Falar com a equipe</a></li>
            <li><a class="button-link" href="index.php">Voltar ao início</a></li>
        </ul>

        <h3 id="cart">Meu carrinho</h3>
        <p id="cart-empty">Seu carrinho está vazio. <a href="produtos.php">Explorar produtos</a>.</p>
        <div class="cards order-list" id="cart-items"></div>
        <p id="cart-summary" class="price" hidden></p>
        <p><a class="buy-button" id="checkout-link" href="pagamento.php">Continuar para pagamento</a></p>
    </main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
