<?php
require_once __DIR__ . '/../src/includes/auth.php';
$pageTitle = 'Login - PC Store';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!pcstore_valid_csrf($_POST['csrf_token'] ?? null)) {
        $mensagem = 'Sua sessão expirou. Atualize a página e tente novamente.';
    } else {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $senha = (string) ($_POST['senha'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
            $mensagem = 'Informe um e-mail válido e sua senha.';
        } else {
            try {
                require_once __DIR__ . '/../src/config/conexao.php';
                $pdo = pcstore_db();
                $consulta = $pdo->prepare(
                    'SELECT id, nome, senha_hash, tipo FROM usuarios WHERE email = :email LIMIT 1'
                );
                $consulta->execute(['email' => $email]);
                $usuario = $consulta->fetch();

                if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['usuario_id'] = (int) $usuario['id'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    $_SESSION['usuario_tipo'] = $usuario['tipo'];

                    header('Location: dashboard.php');
                    exit;
                }

                $mensagem = 'E-mail ou senha inválidos.';
            } catch (PDOException $exception) {
                error_log($exception->getMessage());
                $mensagem = 'Não foi possível entrar. Confira a configuração do banco de dados.';
            }
        }
    }
}
require_once __DIR__ . '/../src/includes/header.php';
?>

    <main>
        <h2>Entrar na PC Store</h2>
        <p class="content-lead">Acesse sua conta para acompanhar seus dados e aproveitar os recursos da PC Store.</p>

        <form action="login.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= pcstore_h(pcstore_csrf_token()) ?>">
            <p>
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" placeholder="aluno@email.com" autocomplete="email" required>
            </p>
            <p>
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" autocomplete="current-password" required>
            </p>
            <button type="submit">Login</button>
            <p class="form-status" role="status" aria-live="polite"><?= pcstore_h($mensagem) ?></p>
        </form>
        <p class="text-center"><a class="button-link" href="cadastro.php">Criar uma conta</a></p>
    </main>

<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>
