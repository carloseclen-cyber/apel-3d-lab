<?php

require dirname(__DIR__) . '/includes/bootstrap.php';
require_manage();
$id = (int)($_GET['id'] ?? 0);
$p = ['name' => '', 'category' => '', 'description' => '', 'price' => '', 'available' => 1];
$images = [];
$error = '';
if ($id) {
    $s = $pdo->prepare('SELECT * FROM products WHERE id=?');
    $s->execute([$id]);
    $found = $s->fetch();
    if (!$found) {
        http_response_code(404);
        exit('Produto não encontrado.');
    }
    $p = $found;
    $s = $pdo->prepare('SELECT * FROM product_images WHERE product_id=? ORDER BY sort_order,id');
    $s->execute([$id]);
    $images = $s->fetchAll();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST) && empty($_FILES)) {
        $error = 'O envio excedeu o limite do servidor. Reduza o tamanho das imagens e tente novamente.';
    } else {
        check_csrf();
        $p['name'] = trim($_POST['name'] ?? '');
        $p['category'] = trim($_POST['category'] ?? '');
        $p['description'] = trim($_POST['description'] ?? '');
        $p['price'] = $_POST['price'] ?? '';
        $p['available'] = isset($_POST['available']) ? 1 : 0;
        $uploads = [];
        $moved = [];
        if ($p['name'] === '' || $p['category'] === '' || $p['description'] === '' || !is_numeric($p['price']) || (float) $p['price'] < 0)
            $error = 'Preencha os campos obrigatórios corretamente.';
        $f = $_FILES['images'] ?? null;
        if (isset($_POST['image_count']) && (int) $_POST['image_count'] > (int) ini_get('max_file_uploads'))
            $error = 'O servidor aceita até ' . ini_get('max_file_uploads') . ' fotos por envio.';
        if (!$error && $f && is_array($f['error'] ?? null)) {
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
            $info = new finfo(FILEINFO_MIME_TYPE);
            foreach ($f['error'] as $k => $code) {
                if ($code === UPLOAD_ERR_NO_FILE)
                    continue;
                if ($code !== UPLOAD_ERR_OK) {
                    $error = 'Uma imagem não foi enviada. Confira o limite de tamanho do servidor.';
                    break;
                }
                $tmp = $f['tmp_name'][$k];
                if (!is_uploaded_file($tmp) || $f['size'][$k] > 10 * 1024 * 1024) {
                    $error = 'Cada imagem deve ter até 10 MB.';
                    break;
                }
                $mime = $info->file($tmp);
                $ext = $allowed[$mime] ?? null;
                if (!$ext || !@getimagesize($tmp)) {
                    $error = 'Use imagens JPG, PNG, WEBP ou GIF válidas.';
                    break;
                }
                $uploads[] = [$tmp, $ext];
            }
        }
        if (!$error) {
            try {
                $pdo->beginTransaction();
                if ($id) {
                    $s = $pdo->prepare('UPDATE products SET name=?,category=?,description=?,price=?,available=? WHERE id=?');
                    $s->execute([$p['name'], $p['category'], $p['description'], $p['price'], $p['available'], $id]);
                } else {
                    $s = $pdo->prepare('INSERT INTO products(name,category,description,price,available) VALUES(?,?,?,?,?)');
                    $s->execute([$p['name'], $p['category'], $p['description'], $p['price'], $p['available']]);
                    $id = (int) $pdo->lastInsertId();
                }
                $remove = array_map('intval', is_array($_POST['remove_images'] ?? null) ? $_POST['remove_images'] : []);
                $removed = [];
                foreach ($images as $im) {
                    if (in_array((int) $im['id'], $remove, true)) {
                        $s = $pdo->prepare('DELETE FROM product_images WHERE id=? AND product_id=?');
                        $s->execute([$im['id'], $id]);
                        $removed[] = $im['image_path'];
                    }
                }
                $s = $pdo->prepare('SELECT COALESCE(MAX(sort_order),-1) FROM product_images WHERE product_id=?');
                $s->execute([$id]);
                $order = (int) $s->fetchColumn() + 1;
                foreach ($uploads as [$tmp, $ext]) {
                    $filename = bin2hex(random_bytes(16)) . '.' . $ext;
                    $dest = dirname(__DIR__) . '/uploads/' . $filename;
                    if (!move_uploaded_file($tmp, $dest))
                        throw new RuntimeException('Falha ao gravar imagem.');
                    $moved[] = $dest;
                    $s = $pdo->prepare('INSERT INTO product_images(product_id,image_path,sort_order) VALUES(?,?,?)');
                    $s->execute([$id, 'uploads/' . $filename, $order++]);
                }
                $pdo->commit();
                foreach ($removed as $path) {
                    if (preg_match('~^uploads/[a-f0-9]+\.(jpg|png|webp|gif)$~i', $path))
                        @unlink(dirname(__DIR__) . '/' . $path);
                }
                header('Location: index.php');
                exit;
            } catch (Throwable $ex) {
                if ($pdo->inTransaction())
                    $pdo->rollBack();
                foreach ($moved as $path)
                    @unlink($path);
                $error = 'Não foi possível salvar o produto. Confira a permissão da pasta uploads e tente novamente.';
                $id = (int)($_GET['id'] ?? 0);
            }
        }
    }
}
$base = '../';
$pageTitle = $id ? 'Editar produto' : 'Novo produto';
require dirname(__DIR__) . '/includes/header.php';
?>
<main class="wrap products"><div class="admin-head"><div><div class="eyebrow">PAINEL DA
    LOJA</div><h2><?=$id ? 'Editar produto' : 'Adicionar produto'?></h2></div><a class="light-btn"
        href="index.php">Voltar</a></div>
    <?php if ($error):?><p class="store-notice"><?=e($error)?></p><?php endif;?>
    <div class="admin-layout"><form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?=csrf()?>">
        <input type="hidden" name="image_count" value="0" data-image-count>
        <label>Nome<input name="name" required value="<?=e($p['name'])?>"></label>
        <label>Categoria<input name="category" required value="<?=e($p['category'])?>"></label>
        <label>Preço (R$)<input name="price" type="number" step="0.01" min="0" required
            value="<?=e($p['price'])?>"></label>
        <label>Descrição<textarea name="description" required><?=e($p['description'])?></textarea></label>
        <label class="check"><input type="checkbox" name="available" <?=$p['available'] ? 'checked' : ''?>> Produto
            disponível</label>
        <label>Imagens<input type="file" name="images[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple
            data-upload></label>
        <small class="field-help">Selecione até <?=e(ini_get('max_file_uploads'))?> fotos por envio. A primeira imagem
            cadastrada aparece no catálogo. Até 10 MB por foto, respeitando o limite total do servidor.</small>
        <div class="image-preview" data-preview></div>
        <?php if ($images):?><h3>Imagens cadastradas</h3><div
            class="existing-images"><?php foreach ($images as $im):?><label><img src="../<?=e($im['image_path'])?>"
                alt="Foto cadastrada"><span><input type="checkbox" name="remove_images[]" value="<?=(int) $im['id']?>">
                    Remover</span></label><?php endforeach;?></div><?php endif;?>
        <div class="form-actions"><button class="btn">Salvar produto</button><a class="light-btn"
            href="index.php">Cancelar</a></div>
    </form></div></main></body></html>
