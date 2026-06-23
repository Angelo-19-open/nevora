<?php
require_once __DIR__ . '/includes/helpers.php';
if (!cart_items()) redirect('cart.php');
$pageTitle = 'Finalizar compra';
$errors = [];
$values = ['name'=>'','email'=>'','phone'=>'','city'=>'','address'=>'','notes'=>'','payment'=>'Yape'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $default) {
        $values[$key] = trim($_POST[$key] ?? $default);
    }
    if ($values['name'] === '') $errors[] = 'Ingresa tu nombre completo.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Ingresa un correo válido.';
    if ($values['phone'] === '') $errors[] = 'Ingresa un número de contacto.';
    if ($values['city'] === '') $errors[] = 'Ingresa tu ciudad.';
    if ($values['address'] === '') $errors[] = 'Ingresa una dirección referencial.';
    if (!in_array($values['payment'], ['Yape', 'Tarjeta', 'Contraentrega'], true)) $errors[] = 'Selecciona un método de pago válido.';

    if (!$errors) {
        $_SESSION['last_order'] = [
            'number' => 'NV-' . date('ymd') . '-' . random_int(100, 999),
            'customer' => $values,
            'items' => cart_items(),
            'subtotal' => cart_subtotal(),
            'shipping' => shipping_cost(cart_subtotal()),
            'total' => cart_total(),
        ];
        unset($_SESSION['cart']);
        redirect('success.php');
    }
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="section compact checkout-grid">
    <div class="checkout-form">
        <p class="kicker">Datos de compra</p>
        <h1>Finaliza tu pedido</h1>
        <p class="lead">Completa los datos para generar una confirmación de compra simulada.</p>
        <?php if ($errors): ?>
            <div class="alert">
                <?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="post">
            <div class="form-grid">
                <label class="form-group"><span>Nombre completo</span><input class="input" name="name" value="<?= e($values['name']) ?>" placeholder="Ej. Frank Solorzano"></label>
                <label class="form-group"><span>Correo</span><input class="input" type="email" name="email" value="<?= e($values['email']) ?>" placeholder="correo@email.com"></label>
                <label class="form-group"><span>Celular</span><input class="input" name="phone" value="<?= e($values['phone']) ?>" placeholder="999 999 999"></label>
                <label class="form-group"><span>Ciudad</span><input class="input" name="city" value="<?= e($values['city']) ?>" placeholder="Trujillo, Lima, etc."></label>
                <label class="form-group full"><span>Dirección referencial</span><input class="input" name="address" value="<?= e($values['address']) ?>" placeholder="Av., calle, referencia"></label>
                <label class="form-group full"><span>Notas opcionales</span><textarea name="notes" rows="3" placeholder="Color preferido, horario de entrega, indicaciones..."><?= e($values['notes']) ?></textarea></label>
                <div class="form-group full">
                    <span>Método de pago</span>
                    <div class="payment-options">
                        <?php foreach (['Yape','Tarjeta','Contraentrega'] as $method): ?>
                            <label><input type="radio" name="payment" value="<?= e($method) ?>" <?= $values['payment'] === $method ? 'checked' : '' ?>> <?= e($method) ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="hero-actions small-actions">
                <button class="btn btn-primary" type="submit">Confirmar pedido</button>
                <a class="btn btn-soft" href="cart.php">Volver al carrito</a>
            </div>
        </form>
    </div>
    <aside class="summary-card checkout-summary">
        <h2>Tu pedido</h2>
        <?php foreach (cart_items() as $item): ?>
            <div class="order-mini"><span><?= e($item['product']['name']) ?> × <?= e((string)$item['qty']) ?></span><strong><?= money($item['subtotal']) ?></strong></div>
        <?php endforeach; ?>
        <div class="summary-line"><span>Subtotal</span><strong><?= money(cart_subtotal()) ?></strong></div>
        <div class="summary-line"><span>Envío</span><strong><?= shipping_cost(cart_subtotal()) > 0 ? money(shipping_cost(cart_subtotal())) : 'Gratis' ?></strong></div>
        <div class="summary-line total"><span>Total</span><strong><?= money(cart_total()) ?></strong></div>
    </aside>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
