<?php
require_once __DIR__ . '/includes/helpers.php';
$id = $_GET['id'] ?? '';
$product = product_by_id($id);
$pageTitle = $product ? $product['name'] : 'Producto no encontrado';
require_once __DIR__ . '/includes/header.php';

if (!$product): ?>
    <section class="section">
        <div class="empty-state">
            <h1>Producto no encontrado</h1>
            <p class="lead">El modelo solicitado no está disponible.</p>
            <a class="btn btn-primary" href="modelos.php">Volver al catálogo</a>
        </div>
    </section>
<?php require_once __DIR__ . '/includes/footer.php'; exit; endif; ?>

<section class="section product-detail">
    <div class="detail-media">
        <img src="<?= e($product['image']) ?>" alt="<?= e($product['alt'] ?? $product['name']) ?>">
    </div>
    <div class="detail-copy">
        <p class="kicker"><?= e($product['category']) ?></p>
        <h1><?= e($product['name']) ?></h1>
        <p class="lead"><?= e($product['description']) ?></p>
        <div class="detail-price"><strong><?= money($product['price']) ?></strong><del><?= money($product['old_price']) ?></del></div>
        <form class="add-form js-add-cart" method="post" action="actions/cart-action.php">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= e($product['id']) ?>">
            <div class="form-grid compact-form">
                <label class="form-group"><span>Variante</span>
                    <select class="select" name="variant">
                        <?php foreach ($product['colors'] as $color): ?>
                            <option value="<?= e($color) ?>"><?= e($color) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="form-group"><span>Cantidad</span>
                    <input class="qty detail-qty" type="number" name="qty" value="1" min="1" max="20">
                </label>
            </div>
            <div class="hero-actions small-actions">
                <button class="btn btn-primary" type="submit">Añadir al carrito</button>
                <a class="btn btn-soft" href="cart.php">Ir al carrito</a>
            </div>
        </form>
        <h2>Características</h2>
        <ul class="check-list">
            <?php foreach ($product['features'] as $feature): ?>
                <li><?= e($feature) ?></li>
            <?php endforeach; ?>
        </ul>
        <table class="spec-table" aria-label="Especificaciones del producto">
            <?php foreach ($product['specs'] as $label => $value): ?>
                <tr><td><?= e($label) ?></td><td><?= e($value) ?></td></tr>
            <?php endforeach; ?>
        </table>
        <a class="text-link" href="modelos.php">← Seguir viendo modelos</a>
    </div>
</section>

<section class="section compact">
    <div class="section-title"><div><p class="kicker">También te puede gustar</p><h2>Más modelos</h2></div></div>
    <div class="products-grid mini-grid">
        <?php foreach (array_slice(array_values(array_filter(products(), fn($p) => $p['id'] !== $product['id'])), 0, 3) as $item): ?>
            <article class="product-card">
                <a class="product-media" href="product.php?id=<?= e($item['id']) ?>"><span class="product-tag"><?= e($item['tag']) ?></span><img src="<?= e($item['image']) ?>" alt="<?= e($item['alt'] ?? $item['name']) ?>"></a>
                <div class="product-body"><div class="product-meta"><h3><?= e($item['name']) ?></h3><div class="product-price"><strong><?= money($item['price']) ?></strong></div></div><a class="btn btn-soft" href="product.php?id=<?= e($item['id']) ?>">Ver detalle</a></div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
