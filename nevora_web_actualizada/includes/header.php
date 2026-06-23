<?php require_once __DIR__ . '/helpers.php'; ?>
<?php
$siteName = 'Névora';
$currentFile = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$defaultDescriptions = [
    'index.php' => 'Névora ofrece almohadas de viaje ergonómicas, suaves y portátiles para descansar mejor en avión, bus, oficina o estudio.',
    'modelos.php' => 'Explora el catálogo de almohadas de viaje Névora: Mocha, Rosé, Sage Mist, Graphite, Kids Dream, packs y modelos premium.',
    'beneficios.php' => 'Conoce los beneficios de Névora: soporte cervical, tacto suave, diseño premium, portabilidad y comodidad para viajes largos.',
    'uso.php' => 'Aprende cómo usar tu almohada de viaje Névora en avión, bus, oficina, estudio o viajes familiares.',
    'contacto.php' => 'Contacta a Névora para consultar modelos, colores, packs, precios, disponibilidad y pedidos por WhatsApp o correo.',
    'cart.php' => 'Revisa tu carrito de compra Névora y continúa con tu pedido simulado.',
    'checkout.php' => 'Finaliza tu pedido simulado de almohadas de viaje Névora.',
    'success.php' => 'Confirmación de pedido Névora.',
    'product.php' => isset($product) && $product ? ($product['description'] ?? $product['short'] ?? '') : 'Detalle de producto Névora.',
];
$pageDescription = trim($pageDescription ?? ($defaultDescriptions[$currentFile] ?? 'Névora, almohadas de viaje cómodas, elegantes y listas para acompañarte en cada trayecto.'));
$pageKeywords = $pageKeywords ?? 'Névora, almohada de viaje, almohada cervical, almohada ergonómica, descanso en movimiento, almohada para avión, almohada para bus, soporte cervical, accesorios de viaje';
$pageTitleText = trim($pageTitle ?? 'Inicio');
$fullTitle = ($pageTitleText === 'Inicio') ? 'Névora · Almohadas de viaje ergonómicas' : $pageTitleText . ' · Névora';
$pageRobots = $pageRobots ?? (in_array($currentFile, ['cart.php','checkout.php','success.php'], true) ? 'noindex,nofollow' : 'index,follow');
$canonical = $pageCanonical ?? site_url($currentFile === 'index.php' ? 'index.php' : $currentFile);
if ($currentFile === 'product.php' && isset($product) && $product) {
    $canonical = site_url('product.php?id=' . rawurlencode($product['id']));
}
$pageImage = $pageImage ?? ((isset($product) && $product) ? $product['image'] : 'assets/img/hero-nevora.webp');
$absoluteImage = site_url($pageImage);
$organizationSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'Névora',
    'url' => site_url('index.php'),
    'logo' => site_url('assets/img/logo-nevora-oficial.png'),
    'slogan' => 'Descanso en movimiento',
    'sameAs' => ['https://www.instagram.com/nevoradescanso']
];
$websiteSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => 'Névora',
    'url' => site_url('index.php'),
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => site_url('modelos.php') . '?q={search_term_string}',
        'query-input' => 'required name=search_term_string'
    ]
];
$productSchema = null;
if (isset($product) && $product) {
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product['name'],
        'image' => site_url($product['image']),
        'description' => $product['description'] ?? $product['short'],
        'brand' => ['@type' => 'Brand', 'name' => 'Névora'],
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => 'PEN',
            'price' => number_format((float)$product['price'], 2, '.', ''),
            'availability' => 'https://schema.org/InStock',
            'url' => $canonical
        ]
    ];
}
?>
<!doctype html>
<html lang="es">
<head>
    <link rel="icon" type="image/png" href="assets/img/logo-nevora-oficial.png">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($fullTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="keywords" content="<?= e($pageKeywords) ?>">
    <meta name="robots" content="<?= e($pageRobots) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta name="theme-color" content="#07172B">
    <meta property="og:locale" content="es_PE">
    <meta property="og:type" content="<?= isset($product) && $product ? 'product' : 'website' ?>">
    <meta property="og:site_name" content="Névora">
    <meta property="og:title" content="<?= e($fullTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($absoluteImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($fullTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= e($absoluteImage) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="assets/css/style.css" as="style">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script type="application/ld+json"><?= json_encode($organizationSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <script type="application/ld+json"><?= json_encode($websiteSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php if ($productSchema): ?><script type="application/ld+json"><?= json_encode($productSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script><?php endif; ?>
</head>
<body>
<div class="top-strip" aria-label="Beneficios rápidos de compra">
    <span>Envío gratis desde S/ 150</span>
    <span>Diseñada para viajes largos</span>
    <span>Soporte cómodo y portable</span>
</div>
<header class="site-header">
    <a class="brand" href="index.php" aria-label="Ir al inicio de Névora">
        <img class="brand-logo" src="assets/img/logo-nevora-oficial.png" alt="Logo oficial de Névora con monito dormido abrazando una almohada azul, símbolo de descanso, ternura y confianza, acompañado del nombre de la marca y el eslogan descanso en movimiento para reforzar identidad visual premium en toda comunicación digital y comercial." width="58" height="58">
        <span class="brand-word">NÉVORA</span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="main-nav">
        <span></span><span></span><span></span>
    </button>
    <nav class="main-nav" id="main-nav" aria-label="Menú principal">
        <a class="<?= active_link('index.php') ?>" href="index.php">Inicio</a>
        <a class="<?= active_link('modelos.php') ?>" href="modelos.php">Modelos</a>
        <a class="<?= active_link('beneficios.php') ?>" href="beneficios.php">Beneficios</a>
        <a class="<?= active_link('uso.php') ?>" href="uso.php">Uso</a>
        <a class="<?= active_link('contacto.php') ?>" href="contacto.php">Contáctanos</a>
        <a class="<?= active_link('cart.php') ?> nav-cart" href="cart.php">Carrito <b><?= cart_count() ?></b></a>
    </nav>
</header>
<div class="nav-backdrop" aria-hidden="true"></div>
<main class="page-shell">
