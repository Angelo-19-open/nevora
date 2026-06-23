<?php
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Pedido confirmado';
$pageRobots = 'noindex,nofollow';
$pageDescription = 'Pantalla de confirmación de compra Névora con resumen del pedido simulado.';
$order = $_SESSION['last_order'] ?? null;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section compact success-section">
    <div class="success-layout">
        <div class="success-content">
            <p class="kicker">Pedido confirmado</p>
            <h1>¡Gracias por comprar en Névora!</h1>
            <p class="lead">Tu pedido simulado fue registrado correctamente. Esta pantalla confirma la compra sin romperse en modo móvil y mantiene clara la información principal.</p>
            <?php if ($order): ?>
                <div class="order-box success-order-box">
                    <div class="summary-line"><span>Número de pedido</span><strong><?= e($order['number']) ?></strong></div>
                    <div class="summary-line"><span>Cliente</span><strong><?= e($order['customer']['name']) ?></strong></div>
                    <div class="summary-line total"><span>Total</span><strong><?= money($order['total']) ?></strong></div>
                </div>
            <?php endif; ?>
            <div class="hero-actions small-actions">
                <a href="modelos.php" class="btn btn-primary">Hacer otra compra</a>
                <a href="index.php" class="btn btn-soft">Volver al inicio</a>
            </div>
        </div>
        <div class="success-visual" aria-label="Gracias por comprar en Névora">
            <img src="assets/img/thank-you.webp" alt="Imagen de agradecimiento de Névora después de la compra, con estilo cálido y mensaje de pedido confirmado, pensada para cerrar la experiencia del cliente con confianza, bienestar, identidad de marca y sensación de servicio cuidado después de cada pedido realizado." loading="eager" decoding="async">
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
