<?php
require_once __DIR__ . '/../includes/helpers.php';

$action = $_POST['action'] ?? '';

if ($action === 'add') {
    $productId = trim($_POST['product_id'] ?? '');
    $product = product_by_id($productId);
    if ($product) {
        $variant = trim($_POST['variant'] ?? $product['colors'][0]);
        if (!in_array($variant, $product['colors'], true)) {
            $variant = $product['colors'][0];
        }
        $qty = max(1, min(20, (int)($_POST['qty'] ?? 1)));
        $key = $productId . '|' . $variant;
        $_SESSION['cart'][$key] = [
            'product_id' => $productId,
            'variant' => $variant,
            'qty' => ($_SESSION['cart'][$key]['qty'] ?? 0) + $qty,
        ];
    }
}

if ($action === 'update') {
    $key = $_POST['key'] ?? '';
    if (isset($_SESSION['cart'][$key])) {
        $qty = max(1, min(20, (int)($_POST['qty'] ?? 1)));
        $_SESSION['cart'][$key]['qty'] = $qty;
    }
}

if ($action === 'remove') {
    $key = $_POST['key'] ?? '';
    unset($_SESSION['cart'][$key]);
}

if ($action === 'clear') {
    unset($_SESSION['cart']);
}

if (is_ajax()) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => true,
        'count' => cart_count(),
        'subtotal' => cart_subtotal(),
        'total' => cart_total(),
    ]);
    exit;
}

$back = $_SERVER['HTTP_REFERER'] ?? '../cart.php';
header('Location: ' . $back);
exit;
