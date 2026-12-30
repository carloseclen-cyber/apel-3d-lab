<?php

require __DIR__ . '/includes/bootstrap.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $s = $pdo->prepare('SELECT * FROM users WHERE email=?');
    $s->execute([$email]);
    $u = $s->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']];
        header('Location: ' . (in_array($u['role'], ['admin', 'manager']) ? 'admin/index.php' : 'account.php'));
        exit;
    }
    $error = 'E-mail ou senha inválidos.';
} $base = ''; $pageTitle = 'Entrar'; require __DIR__ . '/includes/header.php'; ?><main class="wrap"
    style="max-width:480px"><div class="panel"><h1>Entrar na sua conta</h1><?php if ($error):?><p
        class="notice"><?=e($error)?></p><?php endif;?><form method="post"><input type="hidden" name="csrf"
            value="<?=csrf()?>"><label>E-mail<input type="email" name="email" required></label><label>Senha<input
                type="password" name="password" required></label><button class="btn">Entrar</button></form><p
                    class="muted">Ainda não tem conta? <a
                        href="register.php">Cadastre-se</a></p></div></main></body></html>
