<?php

require dirname(__DIR__) . '/includes/bootstrap.php';
require_manage();
$products = $pdo->query('SELECT p.*, (SELECT image_path FROM product_images i WHERE i.product_id=p.id ORDER BY sort_order,id LIMIT 1) image FROM products p ORDER BY p.created_at DESC')->fetchAll();
$base = '../';
$pageTitle = 'Painel da loja';
require dirname(__DIR__) . '/includes/header.php';
?>
<main class="wrap products admin"><div class="admin-head"><div><div class="eyebrow">PAINEL DA
    LOJA</div><h2>Gerenciamento da loja</h2><p class="settings-note">Bem-vindo, <?=e(user()['name'])?>.</p></div>
    <div class="admin-head-actions"><a class="light-btn" href="../settings.php">⚙
        Configurações</a><?php if (is_admin()):?><a class="light-btn"
            href="users.php">Usuários</a><?php endif;?></div></div>
    <div class="admin-layout"><section class="settings-pane"><h3>Produtos</h3><p>Cadastre produtos e organize suas
        fotos.</p><a class="btn" href="product-form.php">+ Adicionar produto</a></section>
        <section class="settings-pane"><h3>Produtos cadastrados</h3><div class="admin-list">
            <?php foreach ($products as $p):?><div class="admin-row"><div class="tiny"><?php if ($p['image']):?><img
                src="../<?=e($p['image'])?>" alt=""><?php else:?>◇<?php endif;?></div>
                <div class="admin-name"><b><?=e($p['name'])?></b><small><?=money($p['price'])?> ·
                <?=$p['available'] ? 'Disponível' : 'Indisponível'?></small></div>
                <a class="link" href="product-form.php?id=<?=(int) $p['id']?>">Editar</a>
                <form method="post" action="delete-product.php"
                    onsubmit="return confirm('Excluir este produto?')"><input type="hidden" name="csrf"
                        value="<?=csrf()?>"><input type="hidden" name="id" value="<?=(int) $p['id']?>"><button
                            type="submit" class="light-btn">Excluir</button></form></div><?php endforeach;?>
            <?php if (!$products):?><p class="empty">Nenhum produto
                cadastrado.</p><?php endif;?></div></section></div></main></body></html>
