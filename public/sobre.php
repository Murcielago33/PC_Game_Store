<?php
$pageTitle = 'Sobre - PC Store';
require_once __DIR__ . '/../src/includes/header.php';
?>

    <main>
        <h2>Sobre a PC Store</h2>
        <p class="content-lead">A PC Store aproxima pessoas da tecnologia com um catálogo pensado para diferentes momentos e necessidades. Reunimos computadores, componentes e acessórios para apoiar projetos de estudo, trabalho e entretenimento.</p>
        <p>Queremos tornar a escolha mais clara: apresentamos informações objetivas sobre os produtos e mantemos canais de atendimento para ajudar você a comparar opções e encontrar uma solução adequada ao seu perfil.</p>

        <section class="content-section">
        <h3>Produtos e atendimento</h3>
        <ul>
            <li>Computadores e notebooks para diferentes rotinas.</li>
            <li>Componentes para atualizar e expandir seu equipamento.</li>
            <li>Periféricos e acessórios para um ambiente mais funcional.</li>
            <li>Orientação para comparar características e compatibilidade.</li>
        </ul>
        <p>Seja para montar um espaço de trabalho, atualizar seu computador ou escolher um acessório, nossa equipe está disponível para esclarecer dúvidas e orientar sua busca.</p>
        </section>
        
        <section class="faq" aria-labelledby="faq-title">
            <h3 id="faq-title">Perguntas frequentes</h3>
            <details>
                <summary>Quais produtos a PC Store oferece?</summary>
                <p>O catálogo reúne computadores, componentes e acessórios para estudo, trabalho e entretenimento.</p>
            </details>
            <details>
                <summary>Como posso tirar dúvidas sobre um produto?</summary>
                <p>Entre em contato com a equipe pela página Contatos para receber ajuda na escolha.</p>
            </details>
            <details>
                <summary>Quais formas de pagamento estão disponíveis?</summary>
                <p>O checkout permite selecionar débito, crédito ou Pix e solicita os dados correspondentes a cada opção.</p>
            </details>
        </section>
        <p class="text-center"><a class="button-link" href="produtos.php">Conhecer o catálogo</a></p>
    </main>

<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>
