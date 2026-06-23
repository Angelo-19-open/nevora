<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function products(): array {
    static $products = null;
    if ($products === null) {
        $products = require __DIR__ . '/../data/products.php';
    }
    return $products;
}

function product_by_id(string $id): ?array {
    foreach (products() as $product) {
        if ($product['id'] === $id) return $product;
    }
    return null;
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function money(float $amount): string {
    return 'S/ ' . number_format($amount, 2);
}

function cart(): array {
    return $_SESSION['cart'] ?? [];
}

function cart_count(): int {
    $count = 0;
    foreach (cart() as $item) {
        $count += (int)($item['qty'] ?? 0);
    }
    return $count;
}

function cart_items(): array {
    $items = [];
    foreach (cart() as $key => $entry) {
        $product = product_by_id($entry['product_id'] ?? '');
        if (!$product) continue;
        $qty = max(1, (int)($entry['qty'] ?? 1));
        $items[] = [
            'key' => $key,
            'product' => $product,
            'variant' => $entry['variant'] ?? $product['colors'][0],
            'qty' => $qty,
            'subtotal' => $qty * (float)$product['price'],
        ];
    }
    return $items;
}

function cart_subtotal(): float {
    return array_sum(array_map(fn($item) => $item['subtotal'], cart_items()));
}

function shipping_cost(float $subtotal): float {
    if ($subtotal <= 0) return 0;
    return $subtotal >= 150 ? 0 : 9.90;
}

function cart_total(): float {
    $subtotal = cart_subtotal();
    return $subtotal + shipping_cost($subtotal);
}


function site_url(string $path = ''): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $base = trim($scriptDir, '/');
    $cleanPath = ltrim($path, '/');
    $prefix = $base !== '' ? '/' . $base : '';
    return $scheme . '://' . $host . $prefix . '/' . $cleanPath;
}

function active_link(string $page): string {
    return basename($_SERVER['PHP_SELF']) === $page ? 'active' : '';
}

function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

function is_ajax(): bool {
    return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
}
