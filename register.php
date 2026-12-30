<?php require __DIR__ . '/includes/bootstrap.php'; $error = ''; if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf(); $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $pass = $_POST['password'] ?? ''; if (strlen($pass) < 8)
        $error = 'A senha deve ter pelo menos 8 caracteres.'; else {
            try {
                $s = $pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'customer')"); $s->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]); header('Location: login.php?created=1'); exit;
            } catch (PDOException $e) {
                $error = 'Não foi possível criar a conta. Verifique se o e-mail já está cadastrado.';
            }
        }
} $base = ''; $pageTitle = 'Criar conta'; require __DIR__ . '/includes/header.php';?><main
    class="wrap" style="max-width:500px"><div class="panel"><h1>Criar conta de cliente</h1><?php if ($error):?><p
        class="notice"><?=e($error)?></p><?php endif;?><form method="post"><input type="hidden" name="csrf"
            value="<?=csrf()?>"><label>Nome<input name="name" required maxlength="120"></label><label>E-mail<input
                type="email" name="email" required></label><label>Senha<input type="password" name="password"
                    minlength="8" required></label><button>Criar conta</button></form><p class="small muted">Novos
                        cadastros sempre recebem perfil de cliente. Eles não podem escolher ser administrador ou
                        gerente.</p></div></main></body></html>
