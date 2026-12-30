<?php

require __DIR__ . '/includes/bootstrap.php';
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'account') {
        require_login();
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['new_password'] ?? '';
        $current = $_POST['current_password'] ?? '';
        if ($name === '' || strlen($name) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190)
            $error = 'Informe nome e e-mail válidos.';
        elseif ($password !== '' && strlen($password) < 8)
            $error = 'A nova senha deve ter pelo menos 8 caracteres.';
        else {
            $s = $pdo->prepare('SELECT password_hash FROM users WHERE id=?');
            $s->execute([user()['id']]);
            $hash = $s->fetchColumn();
            if (!$hash || !password_verify($current, $hash))
                $error = 'Informe sua senha atual para salvar as alterações.';
            else {
                $s = $pdo->prepare('SELECT id FROM users WHERE email=? AND id<>?');
                $s->execute([$email, user()['id']]);
                if ($s->fetchColumn())
                    $error = 'Este e-mail já está cadastrado.';
                else {
                    $s = $pdo->prepare('UPDATE users SET name=?,email=?,password_hash=? WHERE id=?');
                    $s->execute([$name, $email, $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : $hash, user()['id']]);
                    $_SESSION['user']['name'] = $name;
                    $_SESSION['user']['email'] = $email;
                    header('Location: settings.php?saved=account');
                    exit;
                }
            }
        }
    } elseif ($action === 'site') {
        require_admin();
        $phone = preg_replace('/\D/', '', $_POST['whatsapp'] ?? '');
        $email = trim($_POST['contact_email'] ?? '');
        $notice = trim($_POST['store_notice'] ?? '');
        if (($phone !== '' && (strlen($phone) < 10 || strlen($phone) > 15)) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($notice) > 240)
            $error = 'Confira o WhatsApp, o e-mail e o aviso.';
        else {
            try {
                $pdo->exec('CREATE TABLE IF NOT EXISTS site_settings (setting_key VARCHAR(60) PRIMARY KEY, setting_value TEXT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
                $s = $pdo->prepare('INSERT INTO site_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
                $pdo->beginTransaction();
                foreach (['whatsapp' => $phone, 'contact_email' => $email, 'store_notice' => $notice] as $k => $v)
                    $s->execute([$k, $v]);
                $pdo->commit();
                header('Location: settings.php?saved=site');
                exit;
            } catch (Throwable $ex) {
                if ($pdo->inTransaction())
                    $pdo->rollBack();
                $error = 'Não foi possível salvar as configurações. Confira as permissões do banco.';
            }
        }
    }
}
if (isset($_GET['saved']))
    $success = 'Configurações salvas.';
$base = '';
$pageTitle = 'Configurações';
require __DIR__ . '/includes/header.php';
?>
<main class="wrap products"><div class="section-head"><div><div class="eyebrow">APEL 3D LAB</div><h1
    class="settings-title">Configurações</h1><p>Gerencie sua conta e as opções da loja.</p></div></div>
    <?php if ($error):?><p class="store-notice" role="alert"><?=e($error)?></p><?php endif;?>
    <?php if ($success):?><p class="store-notice" role="status"><?=e($success)?></p><?php endif;?>
    <div class="settings-page">
        <section class="settings-pane"><h3>Aparência neste navegador</h3>
            <div class="settings-form-grid"><label>Cor de destaque<select id="accent"><option
                value="gold">Dourado</option><option value="navy">Azul-marinho</option><option
                    value="green">Verde</option></select></label></div>
            <label class="settings-check"><input type="checkbox" id="large-text"> Texto maior</label>
            <p class="settings-note">Estas preferências ficam salvas neste navegador.</p></section>
        <section class="settings-pane"><h3>Minha conta</h3>
            <?php if (user()):?><form method="post"><input type="hidden" name="csrf" value="<?=csrf()?>"><input
                type="hidden" name="action" value="account">
                <div class="settings-form-grid"><label>Nome<input name="name" maxlength="120" required
                    value="<?=e(user()['name'])?>"></label>
                    <label>E-mail<input name="email" type="email" maxlength="190" required
                        value="<?=e(user()['email'])?>"></label>
                    <label>Senha atual<input type="password" name="current_password" autocomplete="current-password"
                        required></label>
                    <label>Nova senha (opcional)<input type="password" name="new_password" minlength="8"
                        autocomplete="new-password"></label></div>
                <button class="btn">Salvar conta</button></form>
            <?php else:?><p><a class="link" href="login.php">Entre na sua conta</a> para editar seus
                dados.</p><?php endif;?></section>
        <?php if (is_admin()):?><section class="settings-pane"><h3>Configurações da loja</h3>
            <form method="post"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="action"
                value="site">
                <div class="settings-form-grid"><label>WhatsApp com código do país<input name="whatsapp"
                    value="<?=e($config['whatsapp'] ?? '')?>" placeholder="5549999999999"></label>
                    <label>E-mail de contato<input type="email" name="contact_email" required
                        value="<?=e($config['contact_email'] ?? '')?>"></label>
                    <label>Aviso da loja (opcional)<input name="store_notice" maxlength="240"
                        value="<?=e($config['store_notice'] ?? '')?>"></label></div>
                <button class="btn">Salvar loja</button></form>
            <p><a class="link" href="admin/users.php">Gerenciar usuários e permissões →</a></p></section><?php endif;?>
    </div></main></body></html>
