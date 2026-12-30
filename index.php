<?php

require __DIR__ . '/includes/bootstrap.php';
$base = '';
$pageTitle = 'Apel 3D Lab | Impressão 3D';
$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$sql = "SELECT p.*, (SELECT image_path FROM product_images i WHERE i.product_id=p.id ORDER BY sort_order,id LIMIT 1) image FROM products p WHERE p.available=1";
$args = [];
if ($q !== '') {
    $sql .= ' AND (p.name LIKE ? OR p.category LIKE ?)';
    $args[] = '%' . $q . '%';
    $args[] = '%' . $q . '%';
}
if ($category !== '') {
    $sql .= ' AND p.category=?';
    $args[] = $category;
}
$st = $pdo->prepare($sql . ' ORDER BY p.created_at DESC');
$st->execute($args);
$products = $st->fetchAll();
$categories = $pdo->query('SELECT DISTINCT category FROM products WHERE available=1 ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
require __DIR__ . '/includes/header.php';
?>
<main>
    <section class="wrap hero"><div><div class="eyebrow">IDEIAS QUE GANHAM FORMA</div><h1>Peças únicas.<br><em>Feitas em
        3D.</em></h1>
        <p>Peças criativas, presentes e soluções personalizadas feitas com impressão 3D.</p>
        <a class="btn" href="#catalogo">Explorar produtos →</a>
        <div class="proof"><span>✓ Impressão 3D</span><span>✓ Personalização</span></div></div>
        <div class="hero-visual" aria-hidden="true"><div class="ring r1"></div><div class="ring r2"></div><div
            class="hero-tile"><div class="cube">◇</div><strong>APEL 3D LAB</strong><small>IMPRESSÃO 3D</small></div><div
                class="float">✦ Feito em 3D</div></div></section>
    <div class="benefits"><div><i>◇</i><span><b>Peças em 3D</b><small>Impressão com
        cuidado</small></span></div><div><i>✧</i><span><b>Personalização</b><small>Ideias sob
            medida</small></span></div><div><i>☏</i><span><b>Atendimento direto</b><small>Fale pelo
                WhatsApp</small></span></div></div>
    <section id="catalogo" class="wrap products"><div class="section-head"><div><div
        class="eyebrow">CATÁLOGO</div><h2>Nossos produtos</h2><p>Explore nossas peças e veja os detalhes de cada
            uma.</p></div>
        <form class="search" method="get"><span>⌕</span><input name="q" value="<?=e($q)?>" placeholder="Buscar produtos"
            aria-label="Buscar produtos"><?php if ($category !== ''):?><input type="hidden" name="category"
                value="<?=e($category)?>"><?php endif;?></form></div>
        <div class="filters"><a class="filter <?=$category === '' ? 'active' : ''?>"
            href="?q=<?=rawurlencode($q)?>#catalogo">Todos</a>
            <?php foreach ($categories as $c):?><a class="filter <?=$category === $c ? 'active' : ''?>"
                href="?category=<?=rawurlencode($c)?>&amp;q=<?=rawurlencode($q)?>#catalogo"><?=e($c)?></a><?php endforeach;?></div>
        <div class="grid"><?php foreach ($products as $p):?><article class="card"><a
            href="product.php?id=<?=(int) $p['id']?>">
            <div class="photo"><?php if ($p['image']):?><img src="<?=e($p['image'])?>" alt="<?=e($p['name'])?>"
                loading="lazy"><?php else:?><div class="placeholder"><span>◇</span><small>APEL 3D
                    LAB</small></div><?php endif;?></div>
            <div class="card-body"><h3><?=e($p['name'])?></h3><p><?=e($p['category'])?></p><div
                class="card-foot"><b><?=money($p['price'])?></b><span class="link">Ver produto
                    →</span></div></div></a></article><?php endforeach;?></div>
        <?php if (!$products):?><p class="empty">Nenhum produto encontrado.</p><?php endif;?></section>
    <section class="wrap about" id="sobre" style="display:grid"><div class="about-mark"><img src="assets/Logo.png"
        alt="Apel 3D Lab"></div><div><div class="eyebrow">SOBRE NÓS</div><h2>Da ideia à peça em 3D.</h2><p>O Apel 3D Lab
            cria peças e presentes personalizados com impressão 3D.</p></div></section>
    <section class="wrap contact" id="contato"><div><div class="eyebrow">CONTATO</div><h2>Vamos conversar?</h2><p>Entre
        em contato para consultar produtos e projetos personalizados.</p><div class="contact-details"><a
            href="mailto:<?=e($config['contact_email'] ?? '')?>"><?=e($config['contact_email'] ?? '')?></a></div></div><a
                class="btn" href="https://wa.me/<?=e(preg_replace('/\D/', '', $config['whatsapp'] ?? ''))?>" target="_blank"
                rel="noopener">Falar no WhatsApp</a></section>
</main><footer class="brand "><img src="assets/Logo.png"  alt="Apel 3D Lab"><span>© <?=date('Y')?> Apel 3D
    Lab</span></footer></body></html>
