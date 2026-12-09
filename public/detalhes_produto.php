<?php
$pageTitle = 'Detalhes do produto - PC Store';
require_once __DIR__ . '/../src/includes/header.php';
?>

    <main>
        <h2>Detalhes do produto</h2>
        <section class="product-detail">
            <img src="img/backgrond_car.jpeg" alt="Notebook para estudos">
            <div>
                <h3>Notebook para estudos</h3>
                <p>Uma opção prática para acompanhar sua rotina de estudos, trabalho e entretenimento. Consulte as especificações e escolha os acessórios mais adequados para o seu dia a dia.</p>
                <ul>
                    <li>Memória de 8 GB para tarefas diárias.</li>
                    <li>Armazenamento SSD de 256 GB.</li>
                    <li>Indicado para estudos, trabalho e navegação.</li>
                </ul>
                <p class="price">R$ 2.500,00</p>
                <a class="button-link buy-button" href="pagamento.php">Ir para pagamento</a>
            </div>
        </section>
        <p class="content-lead">Precisa de ajuda para escolher? Nossa equipe pode orientar você sobre compatibilidade, acessórios e opções para seu perfil.</p>
        <p class="text-center">Dúvidas? <a href="contatos.php">Entre em contato com nossa equipe</a>.</p>
    </main>

<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>