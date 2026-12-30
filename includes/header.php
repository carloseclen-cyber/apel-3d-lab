<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=e($pageTitle ?? 'Apel 3D Lab')?></title>
    <link rel="stylesheet" href="<?=e($base ?? '')?>assets/style.css">
    <link rel="stylesheet" href="<?=e($base ?? '')?>assets/pages.css">
    <script defer src="<?=e($base ?? '')?>assets/site.js"></script>
</head><body>
    <header class="header"><a class="brand" href="<?=e($base ?? '')?>index.php"><img
        src="<?=e($base ?? '')?>assets/Logo.png" alt="Apel 3D Lab"></a>
        <nav id="site-nav"><a href="<?=e($base ?? '')?>index.php">Início</a><a
            href="<?=e($base ?? '')?>index.php#catalogo">Produtos</a><a
                href="<?=e($base ?? '')?>index.php#sobre">Sobre</a><a
                    href="<?=e($base ?? '')?>index.php#contato">Contato</a>
            <span class="mobile-account"><?php if (user()):?><a href="<?=e($base ?? '')?>account.php">Minha conta</a> <a
                href="<?=e($base ?? '')?>logout.php">Sair</a><?php else:?><a
                    href="<?=e($base ?? '')?>login.php">Entrar</a> <a href="<?=e($base ?? '')?>register.php">Criar
                        conta</a><?php endif;?></span></nav>
        <div class="actions"><a class="round settings-open" href="<?=e($base ?? '')?>settings.php" title="Configurações"
            aria-label="Configurações">⚙</a>
            <?php if (user()):?><a class="light-btn account" href="<?=e($base ?? '')?>account.php">Minha
                conta</a><?php if (can_manage()):?><a class="light-btn"
                    href="<?=e($base ?? '')?>admin/index.php">Painel</a><?php endif;?><a class="light-btn account"
                        href="<?=e($base ?? '')?>logout.php">Sair</a>
            <?php else:?><a class="light-btn account" href="<?=e($base ?? '')?>login.php">Entrar</a><?php endif;?>
            <button class="round mobile" type="button" data-menu aria-label="Abrir menu"
                aria-expanded="false">☰</button></div></header>
    <?php if (!empty($config['store_notice'])): ?><div
        class="store-notice"><?=e($config['store_notice'])?></div><?php endif; ?>
