<?php
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Modelos';
$allProducts = products();
$categories = array_values(array_unique(array_map(fn($p) => $p['category'], $allProducts)));
$visualIds = ['mocha','rose','sage-mist','graphite','kids-dream','duo-pack'];
$visualModels = array_values(array_filter($allProducts, fn($p) => in_array($p['id'], $visualIds, true)));
require_once __DIR__ . '/includes/header.php';
?>
<section class="section compact page-hero slim-hero catalog-hero">
    <div class="page-hero-copy">
        <p class="kicker">Catálogo Névora</p>
        <h1>Catálogo claro, moderno y fácil de elegir.</h1>
        <p class="lead">Explora modelos NÉVORA por estilo, color, uso y ocasión. Cada tarjeta muestra una opción diferente para viajes largos, regalos, uso familiar, oficina o descanso diario.</p>
        <div class="hero-actions small-actions">
            <a href="#catalogo" class="btn btn-primary">Explorar catálogo</a>
            <a href="contacto.php" class="btn btn-soft">Consultar modelo</a>
        </div>
        <div class="mini-stats">
            <div><strong><?= count($allProducts) ?></strong><span>modelos activos</span></div>
            <div><strong><?= count($categories) ?></strong><span>categorías</span></div>
            <div><strong>6</strong><span>imágenes nuevas</span></div>
        </div>
    </div>
    <div class="brand-showcase compact-logo-card product-poster-hero">
        <img src="assets/img/product-classic-real.webp" alt="Almohada de viaje Névora Classic en tonos azul y crema, presentada como producto principal del catálogo, ideal para mostrar comodidad cervical, textura suave, diseño moderno, descanso portátil y estilo visual premium para viajes, oficina, estudio o uso cotidiano.">
    </div>
</section>

<section class="section compact model-collections">
    <div class="section-title">
        <div>
            <p class="kicker">Colecciones</p>
            <h2>Elige por estilo, no solo por precio</h2>
        </div>
        <p class="lead">Esto hace que la página se sienta más viva: el usuario no ve productos duplicados, sino líneas con personalidad propia.</p>
    </div>
    <div class="collection-grid">
        <article><span>01</span><b>Línea Esencial</b><p>Modelos cómodos, ligeros y directos para viajes cortos, estudios, oficina o trayectos diarios.</p></article>
        <article><span>02</span><b>Línea Premium</b><p>Más soporte, mejores acabados y sensación de producto superior para viajes largos o regalo.</p></article>
        <article><span>03</span><b>Ediciones Color</b><p>Mocha, Rosé, Sage Mist y tonos que le dan variedad visual al catálogo.</p></article>
        <article><span>04</span><b>Packs de viaje</b><p>Opciones completas para comprar en combo, regalar o viajar acompañado.</p></article>
    </div>
</section>

<section class="section compact">
    <div class="section-title">
        <div>
            <p class="kicker">Modelos visuales</p>
            <h2>Nuevas imágenes agregadas al catálogo</h2>
        </div>
        <p class="lead">Estos son los modelos que pediste con colores distintos. Ahora aparecen dentro de la página y también en sus detalles de compra.</p>
    </div>
    <div class="model-showcase-grid">
        <?php foreach ($visualModels as $product): ?>
            <article class="model-showcase-card">
                <a href="product.php?id=<?= e($product['id']) ?>">
                    <img src="<?= e($product['image']) ?>" alt="<?= e($product['alt'] ?? $product['name']) ?>">
                    <div>
                        <span><?= e($product['category']) ?></span>
                        <h3><?= e($product['name']) ?></h3>
                        <p><?= e($product['short']) ?></p>
                    </div>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section compact">
    <div class="split">
        <div class="copy-card">
            <p class="kicker">Diferenciación</p>
            <h2>Por qué ahora los modelos se sienten diferentes</h2>
            <p class="lead">Antes los productos podían parecer variantes repetidas. Ahora cada línea tiene color, intención comercial y una imagen que refuerza su personalidad.</p>
            <ul class="check-list">
                <li><strong>Mocha:</strong> sobrio, cálido y elegante.</li>
                <li><strong>Rosé:</strong> tierno, visual y perfecto para regalo.</li>
                <li><strong>Sage Mist:</strong> natural, relajante y moderno.</li>
                <li><strong>Graphite:</strong> urbano, discreto y premium.</li>
                <li><strong>Kids Dream:</strong> suave, infantil y familiar.</li>
                <li><strong>Pack Duo:</strong> ideal para pareja, familia o promoción.</li>
            </ul>
        </div>
        <div class="visual-card product-only">
            <img src="assets/img/product-duo-pack-premium.webp" alt="Pack Névora Duo con dos almohadas de viaje combinadas en colores premium, ideal para parejas, familias o regalos, ofreciendo comodidad compartida, mejor precio por conjunto, soporte cervical suave y una presentación elegante para viajar acompañado en cada trayecto compartido especial.">
        </div>
    </div>
</section>

<section class="section compact" id="catalogo">
    <div class="section-title">
        <div>
            <p class="kicker">Todos los productos</p>
            <h2>Catálogo completo Névora</h2>
        </div>
        <p class="lead">Filtra por categoría y revisa colores, precios y detalles sin que la tarjeta se rompa en modo móvil.</p>
    </div>
    <div class="product-toolbar sticky-product-toolbar">
        <div class="filter-pills" aria-label="Filtros de productos">
            <button class="filter-pill active" data-filter="all" type="button">Todos</button>
            <?php foreach ($categories as $category): ?>
                <button class="filter-pill" data-filter="<?= e($category) ?>" type="button"><?= e($category) ?></button>
            <?php endforeach; ?>
        </div>
        <a href="beneficios.php" class="btn btn-soft">Ver beneficios →</a>
    </div>
    <div class="products-grid catalog-grid">
        <?php foreach ($allProducts as $product): ?>
            <article class="product-card" data-category="<?= e($product['category']) ?>">
                <a class="product-media" href="product.php?id=<?= e($product['id']) ?>">
                    <span class="product-tag"><?= e($product['tag']) ?></span>
                    <img src="<?= e($product['image']) ?>" alt="<?= e($product['alt'] ?? $product['name']) ?>">
                </a>
                <div class="product-body">
                    <div class="product-meta">
                        <div>
                            <div class="product-category"><?= e($product['category']) ?></div>
                            <h3><?= e($product['name']) ?></h3>
                        </div>
                        <div class="product-price">
                            <strong><?= money($product['price']) ?></strong>
                            <del><?= money($product['old_price']) ?></del>
                        </div>
                    </div>
                    <p><?= e($product['short']) ?></p>
                    <div class="color-chips" aria-label="Colores disponibles">
                        <?php foreach (array_slice($product['colors'], 0, 3) as $color): ?>
                            <span><?= e($color) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <form class="add-form js-add-cart" method="post" action="actions/cart-action.php">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= e($product['id']) ?>">
                        <div class="add-form-row">
                            <select class="select" name="variant" aria-label="Color o variante">
                                <?php foreach ($product['colors'] as $color): ?>
                                    <option value="<?= e($color) ?>"><?= e($color) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input class="qty" type="number" name="qty" value="1" min="1" max="20" aria-label="Cantidad">
                        </div>
                        <div class="product-actions">
                            <button class="btn btn-primary" type="submit">Añadir</button>
                            <a class="btn btn-soft" href="product.php?id=<?= e($product['id']) ?>">Detalle</a>
                        </div>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section compact">
    <div class="section-title">
        <div>
            <p class="kicker">Comparador rápido</p>
            <h2>Qué modelo conviene según el viaje</h2>
        </div>
    </div>
    <div class="comparison-table-wrap">
        <table class="comparison-table">
            <thead>
                <tr><th>Necesidad</th><th>Modelo recomendado</th><th>Por qué funciona</th></tr>
            </thead>
            <tbody>
                <tr><td>Viaje corto o uso diario</td><td>Névora Classic / Travel Soft</td><td>Ligera, cómoda y fácil de guardar.</td></tr>
                <tr><td>Viaje largo</td><td>Névora Premium / Lux / Graphite</td><td>Más soporte, mejor acolchado y acabado superior.</td></tr>
                <tr><td>Regalo visual</td><td>Névora Rosé / Moon Cream / Sleep Kit</td><td>Colores suaves y presentación más emocional.</td></tr>
                <tr><td>Familia o pareja</td><td>Kids Dream / Pack Duo</td><td>Opciones para niños o compra acompañada.</td></tr>
                <tr><td>Estilo natural</td><td>Névora Sage Mist / Mocha</td><td>Tonos calmados que combinan con equipaje claro o sobrio.</td></tr>
            </tbody>
        </table>
    </div>
</section>

<section class="section compact">
    <div class="chooser-grid chooser-grid-wide">
        <article><b>Compra rápida</b><span>Classic o Travel Soft</span><p>Buenos para trayectos cortos, buses y uso frecuente.</p></article>
        <article><b>Mayor comodidad</b><span>Premium, Lux o Graphite</span><p>Recomendados para vuelos, viajes largos y descanso más estable.</p></article>
        <article><b>Regalo completo</b><span>Sleep Kit o Rosé</span><p>Mejor presentación para sorprender sin perder utilidad.</p></article>
        <article><b>Viaje acompañado</b><span>Pack Duo o Kids Dream</span><p>Opciones pensadas para pareja, familia o niños.</p></article>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
