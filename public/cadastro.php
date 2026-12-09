<?php
require_once __DIR__ . '/../src/includes/auth.php';
$pageTitle = 'Cadastro - PC Store';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!pcstore_valid_csrf($_POST['csrf_token'] ?? null)) {
        $mensagem = 'Sua sessão expirou. Atualize a página e tente novamente.';
    } else {
        $nome = trim((string) ($_POST['nome'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $senha = (string) ($_POST['senha'] ?? '');

        if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 8) {
            $mensagem = 'Informe um nome, um e-mail válido e uma senha com pelo menos 8 caracteres.';
        } else {
            try {
                require_once __DIR__ . '/../src/config/conexao.php';
                $pdo = pcstore_db();
                $consulta = $pdo->prepare(
                    'INSERT INTO usuarios (nome, email, senha_hash) VALUES (:nome, :email, :senha_hash)'
                );
                $consulta->execute([
                    'nome' => $nome,
                    'email' => $email,
                    'senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
                ]);

                session_regenerate_id(true);
                $_SESSION['usuario_id'] = (int) $pdo->lastInsertId();
                $_SESSION['usuario_nome'] = $nome;
                $_SESSION['usuario_tipo'] = 'cliente';

                header('Location: dashboard.php');
                exit;
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    $mensagem = 'Este e-mail já está cadastrado.';
                } else {
                    error_log($exception->getMessage());
                    $mensagem = 'Não foi possível concluir o cadastro. Confira a configuração do banco de dados.';
                }
            }
        }
    }
}
require_once __DIR__ . '/../src/includes/header.php';
?>

    <main>
        <h2>Criar uma conta</h2>
        <p class="content-lead">Crie sua conta para reunir seus dados de acesso e agilizar sua experiência na PC Store.</p>

        <form action="cadastro.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= pcstore_h(pcstore_csrf_token()) ?>">
            <p>
                <label for="nome">Nome completo:</label>
                <input type="text" id="nome" name="nome" autocomplete="name" required>
            </p>
            <p>
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" placeholder="aluno@email.com" autocomplete="email" required>
            </p>
            <p>
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" autocomplete="new-password" minlength="8" required>
            </p>
            <button type="submit">Cadastrar</button>
            <button type="reset">Limpar</button>
            <p class="form-status" role="status" aria-live="polite"><?= pcstore_h($mensagem) ?></p>
        </form>
        <p class="text-center"><a class="button-link" href="login.php">Já tenho uma conta</a></p>
    </main>

<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>
