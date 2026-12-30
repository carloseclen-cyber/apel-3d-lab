<?php require __DIR__ . '/includes/bootstrap.php'; require_login(); $base = ''; $pageTitle = 'Minha conta'; require __DIR__ . '/includes/header.php';?><main
    class="wrap"><div class="panel"><h1>Olá, <?=e(user()['name'])?></h1><p>Esta é sua área de
        cliente.</p><p><b>E-mail:</b> <?=e(user()['email'])?></p><p><b>Tipo de acesso:</b> Cliente</p><p
            class="muted">Nesta versão inicial, o cliente pode consultar o catálogo e gerenciar sua sessão. O painel de
            administração não aparece para contas de cliente.</p><a class="btn" href="index.php">Voltar à
                loja</a></div></main></body></html>
