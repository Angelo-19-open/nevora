<?php
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Carrito';
require_once __DIR__ . '/includes/header.php';
$items = cart_items();
$subtotal = cart_subtotal();
$shipping = shipping_cost($subtotal);
$total = cart_total();
?>
<section class="section compact">
    <div class="section-title">
        <div><p class="kicker">Carrito</p><h1>Tu selección</h1></div>
        <a href="modelos.php" class="btn btn-soft">Seguir comprando</a>
    </div>
    <?php if (!$items): ?>
        <div class="empty-state">
            <img src="assets/img/hero-nevora.webp" alt="Imagen principal de Névora con almohadas de viaje premium, colores suaves y ambiente de descanso, destacando la propuesta de comodidad ergonómica, diseño elegante, portabilidad y bienestar para personas que desean descansar mientras se mantienen en movimiento con estilo moderno premium.">
            <h2>Tu carrito está vacío</h2>
            <p class="lead">Añade un modelo de Névora para continuar con la compra simulada.</p>
            <a href="modelos.php" class="btn btn-primary">Ver modelos</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-list">
                <?php foreach ($items as $item): $product = $item['product']; ?>
                    <article class="cart-item">
                        <img src="<?= e($product['image']) ?>" alt="<?= e($product['alt'] ?? $product['name']) ?>">
                        <div>
                            <h3><?= e($product['name']) ?></h3>
                            <small>Variante: <?= e($item['variant']) ?></small>
                            <div class="cart-controls">
                                <form class="cart-update" method="post" action="actions/cart-action.php">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="key" value="<?= e($item['key']) ?>">
                                    <input class="qty" type="number" name="qty" value="<?= e((string)$item['qty']) ?>" min="1" max="20" aria-label="Cantidad">
                                </form>
                                <form method="post" action="actions/cart-action.php">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="key" value="<?= e($item['key']) ?>">
                                    <button class="remove-btn" type="submit">Eliminar</button>
                                </form>
                            </div>
                        </div>
                        <strong class="line-total"><?= money($item['subtotal']) ?></strong>
                    </article>
                <?php endforeach; ?>
            </div>
            <aside class="summary-card">
                <h2>Resumen</h2>
                <div class="summary-line"><span>Subtotal</span><strong><?= money($subtotal) ?></strong></div>
                <div class="summary-line"><span>Envío</span><strong><?= $shipping > 0 ? money($shipping) : 'Gratis' ?></strong></div>
                <div class="summary-line total"><span>Total</span><strong><?= money($total) ?></strong></div>
                <a href="checkout.php" class="btn btn-gold full-btn">Finalizar compra</a>
                <form method="post" action="actions/cart-action.php" class="clear-form">
                    <input type="hidden" name="action" value="clear">
                    <button class="btn btn-ghost full-btn" type="submit">Vaciar carrito</button>
                </form>
            </aside>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
