<?php require dirname(__DIR__) . '/includes/bootstrap.php'; require_admin(); $error = ''; if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf(); $uid = (int)($_POST['user_id'] ?? 0); $role = $_POST['role'] ?? 'customer'; if (in_array($role, ['manager', 'customer'], true) && $uid !== (int) user()['id']) {
        $s = $pdo->prepare('UPDATE users SET role=? WHERE id=?'); $s->execute([$role, $uid]);
    } else {
        $error = 'Não é permitido alterar o próprio perfil ou criar outro administrador por esta tela.';
    }
} $users = $pdo->query('SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC')->fetchAll(); $base = '../'; $pageTitle = 'Usuários e permissões'; require dirname(__DIR__) . '/includes/header.php';?><main
    class="wrap"><div class="panel"><h1>Usuários e permissões</h1><p>Somente o administrador principal pode alterar os
        perfis. Para segurança, esta tela permite conceder perfil de gerente ou cliente; novos administradores devem ser
        criados diretamente pelo banco/CLI.</p><?php if ($error):?><p
            class="notice"><?=e($error)?></p><?php endif;?><table
                class="table"><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Alterar
                    perfil</th></tr><?php foreach ($users as $u):?><tr><td><?=e($u['name'])?></td><td><?=e($u['email'])?></td><td><?=e($u['role'])?></td><td><?php if ($u['id'] !== (int) user()['id']):?><form
                        method="post" style="display:flex;gap:6px"><input type="hidden" name="csrf"
                            value="<?=csrf()?>"><input type="hidden" name="user_id" value="<?=$u['id']?>"><select
                                name="role"><option value="customer"
                        <?=$u['role'] === 'customer' ? 'selected' : ''?>>Cliente</option><option value="manager"
                        <?=$u['role'] === 'manager' ? 'selected' : ''?>>Gerente</option></select><button>Salvar</button></form><?php else:?>Conta
                            atual<?php endif;?></td></tr><?php endforeach;?></table><p><a href="index.php">← Voltar ao
                            painel</a></p></div></main></body></html>
