<?php

require dirname(__DIR__) . '/includes/bootstrap.php';
require_manage();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Use o painel para excluir produtos.');
}
check_csrf();
$id = (int)($_POST['id'] ?? 0);
$s = $pdo->prepare('SELECT image_path FROM product_images WHERE product_id=?');
$s->execute([$id]);
$paths = $s->fetchAll(PDO::FETCH_COLUMN);
$s = $pdo->prepare('DELETE FROM products WHERE id=?');
$s->execute([$id]);
foreach ($paths as $path) {
    if (preg_match('~^uploads/[a-f0-9]+\.(jpg|png|webp|gif)$~i', $path))
        @unlink(dirname(__DIR__) . '/' . $path);
}
header('Location: index.php');
exit;
