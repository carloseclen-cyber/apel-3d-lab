<?php

require __DIR__ . '/includes/bootstrap.php';
$id = (int)($_GET['id'] ?? 0);
$s = $pdo->prepare('SELECT * FROM products WHERE id=? AND available=1');
$s->execute([$id]);
$p = $s->fetch();
if (!$p) {
    http_response_code(404);
    exit('Produto não encontrado.');
}
$s = $pdo->prepare('SELECT image_path FROM product_images WHERE product_id=? ORDER BY sort_order,id');
$s->execute([$id]);
$images = $s->fetchAll(PDO::FETCH_COLUMN);
$base = '';
$pageTitle = $p['name'];
require __DIR__ . '/includes/header.php';
?>
<main class="wrap products"><a class="link" href="index.php#catalogo">← Voltar ao catálogo</a>
    <div class="product-modal product-page">
        <div data-gallery><?php if ($images):?><div class="detail-gallery"><img data-main-image src="<?=e($images[0])?>"
            alt="<?=e($p['name'])?>">
            <?php if (count($images) > 1):?><button class="detail-arrow prev" type="button" data-prev
                aria-label="Foto anterior">‹</button><button class="detail-arrow next" type="button" data-next
                    aria-label="Próxima foto">›</button><span class="detail-count" data-count>1 /
                <?=count($images)?></span><?php endif;?></div>
            <div class="detail-thumbs"><?php foreach ($images as $i => $image):?><button type="button"
                class="detail-thumb <?=$i === 0 ? 'active' : ''?>" data-thumb data-src="<?=e($image)?>"
                aria-label="Foto <?=$i + 1?>"><img src="<?=e($image)?>" alt=""></button><?php endforeach;?></div>
        <?php else:?><div class="detail-gallery"><div class="placeholder"><span>◇</span><small>APEL 3D
            LAB</small></div></div><?php endif;?></div>
        <div class="detail-info"><div class="eyebrow"><?=e($p['category'])?></div><h1><?=e($p['name'])?></h1><b
            class="detail-price"><?=money($p['price'])?></b><p><?=nl2br(e($p['description']))?></p>
            <a class="btn" target="_blank" rel="noopener"
                href="https://wa.me/<?=e(preg_replace('/\D/', '', $config['whatsapp'] ?? ''))?>?text=<?=rawurlencode('Olá! Tenho interesse no produto ' . $p['name'] . ' - ' . money($p['price']))?>">Consultar
                pelo WhatsApp</a></div></div></main></body></html>
