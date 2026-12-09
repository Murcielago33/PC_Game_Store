    <footer>
        <p>© <?= date('Y') ?> PC Store</p>
        <p>Todos os direitos reservados</p>
        <?php if (($showContactLink ?? true) === true): ?>
            <p><a href="contatos.php">Fale conosco</a></p>
        <?php endif; ?>
    </footer>
</body>
</html>
