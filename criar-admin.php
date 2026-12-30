<?php

// Execute uma única vez pelo navegador local e APAGUE este arquivo depois.
require __DIR__ . '/includes/bootstrap.php';
$count = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
    check_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    if (strlen($pass) < 10) {
        $msg = 'Use uma senha com pelo menos 10 caracteres.';
    } else {
        $s = $pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')");
        $s->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        $msg = 'Administrador criado. Apague agora o arquivo criar-admin.php.';
        $count = 1;
    }
}
?><!doctype html><html lang="pt-BR"><meta charset="utf-8"><meta name="viewport"
    content="width=device-width,initial-scale=1"><title>Criar administrador</title><body
        style="font:16px Arial;max-width:520px;margin:50px auto;padding:20px"><h1>Configuração
            inicial</h1><?php if ($msg):?><p><?=htmlspecialchars($msg)?></p><?php endif;?><?php if ($count === 0):?><form
                method="post"><input type="hidden" name="csrf" value="<?=csrf()?>"><p>Nome<br><input name="name"
                    required style="width:100%;padding:10px"></p><p>E-mail<br><input type="email" name="email"
                        value="carloseduardoclen@gmail.com" required style="width:100%;padding:10px"></p><p>Senha
                            (mínimo 10 caracteres)<br><input type="password" name="password" required
                                style="width:100%;padding:10px"></p><button style="padding:12px">Criar administrador
                                    principal</button></form><?php else:?><p>Já existe um administrador cadastrado. Por
                                        segurança, esta página está desativada.</p><?php endif;?></body></html>
