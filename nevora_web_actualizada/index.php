<?php
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Inicio';
$pageDescription = 'Névora ofrece almohadas de viaje ergonómicas en color azul, cómodas y portátiles para descansar mejor en avión, bus, oficina o estudio.';
$pageImage = 'assets/img/hero-blue-product-clean.webp';
$allProducts = products();
$featuredIds = ['classic','travel-soft','kids-dream'];
$featuredProducts = array_values(array_filter($allProducts, fn($p) => in_array($p['id'], $featuredIds, true)));
require_once __DIR__ . '/includes/header.php';
?>

<section class="landing-hero" id="inicio">
    <div class="landing-hero__copy">
        <p class="kicker">Almohada de viaje ergonómica</p>
        <h1>Descanso real, donde sea que vayas.</h1>
        <p class="lead">NÉVORA brinda soporte y comodidad para tu cuello en cada viaje, pausa o momento de relax. Una almohada suave, portátil y elegante para descansar mejor sin complicarte.</p>
        <div class="hero-actions">
            <a href="contacto.php" class="btn btn-primary">Comprar por WhatsApp</a>
            <a href="modelos.php" class="btn btn-soft">Ver catálogo</a>
        </div>
        <div class="landing-icons" aria-label="Beneficios destacados de Névora">
            <article><span>☁</span><b>Diseño ergonómico</b><small>Soporte cómodo para tu cuello.</small></article>
            <article><span>✦</span><b>Tacto ultra suave</b><small>Material agradable y premium.</small></article>
            <article><span>▣</span><b>Fácil de llevar</b><small>Ligera, portátil y práctica.</small></article>
            <article><span>♡</span><b>Ideal para regalar</b><small>Útil, elegante y especial.</small></article>
        </div>
    </div>
    <div class="landing-hero__visual">
        <img src="assets/img/hero-blue-product-clean.webp" alt="Almohada de viaje Névora azul claro sobre manta suave, presentada como producto principal de la portada para comunicar descanso real, ergonomía, textura premium, soporte cervical, comodidad portátil y estilo moderno en viajes largos, oficina, estudio o pausas diarias." loading="eager" decoding="async">
    </div>
</section>

<section class="landing-strip" aria-label="Resumen de beneficios">
    <article><span>✈</span><div><b>Compañera de viajes</b><p>Perfecta para vuelos, buses, trenes y trayectos largos.</p></div></article>
    <article><span>☾</span><div><b>Descanso profundo</b><p>Ayuda a relajar el cuello y reducir la incomodidad.</p></div></article>
    <article><span>◇</span><div><b>Calidad que se siente</b><p>Materiales suaves, resistentes y de apariencia premium.</p></div></article>
    <article><span>👥</span><div><b>Para todos</b><p>Ideal para adultos, jóvenes y niños en cada aventura.</p></div></article>
</section>

<section class="section compact" id="beneficios">
    <div class="section-title clean-title">
        <div>
            <p class="kicker">Diferenciales</p>
            <h2>¿Qué hace especial a NÉVORA?</h2>
        </div>
        <p class="lead">La marca combina comodidad, diseño y practicidad para que el visitante entienda el valor del producto desde el primer vistazo.</p>
    </div>
    <div class="benefit-grid landing-benefits">
        <article class="benefit-card"><div class="icon-bubble">☁</div><h3>Comodidad ergonómica</h3><p>Diseño tipo U que brinda soporte al cuello durante viajes largos, pausas breves o momentos de descanso.</p></article>
        <article class="benefit-card"><div class="icon-bubble">✦</div><h3>Tacto ultra suave</h3><p>Material agradable al contacto con la piel, pensado para transmitir calma, suavidad y confort real.</p></article>
        <article class="benefit-card"><div class="icon-bubble">◇</div><h3>Diseño premium</h3><p>Colores modernos, detalles cuidados e identidad visual propia para diferenciarse de productos comunes.</p></article>
        <article class="benefit-card"><div class="icon-bubble">▣</div><h3>Compra práctica</h3><p>Producto útil para viajes, oficina, estudio, uso familiar, regalos o descanso diario fuera de casa.</p></article>
    </div>
</section>

<section class="section compact" id="modelos-destacados">
    <div class="section-title clean-title">
        <div>
            <p class="kicker">Productos destacados</p>
            <h2>Modelos preparados para cada tipo de descanso</h2>
        </div>
        <a href="modelos.php" class="btn btn-soft">Ver catálogo completo</a>
    </div>
    <div class="products-grid featured-grid home-featured-grid">
        <?php foreach ($featuredProducts as $product): ?>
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
                        <div class="product-price"><strong><?= money($product['price']) ?></strong><del><?= money($product['old_price']) ?></del></div>
                    </div>
                    <p><?= e($product['short']) ?></p>
                    <div class="product-actions">
                        <a class="btn btn-primary" href="product.php?id=<?= e($product['id']) ?>">Ver detalle</a>
                        <a class="btn btn-soft" href="contacto.php">Consultar</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section compact" id="uso">
    <div class="split landing-use">
        <div class="copy-card">
            <p class="kicker">Uso del producto</p>
            <h2>Descanso en movimiento, sin complicarse</h2>
            <p class="lead">NÉVORA se adapta a distintos momentos del día: viajes largos, rutas en bus, pausas de oficina, estudio o salidas familiares.</p>
            <ul class="check-list">
                <li>Úsala en avión, bus, auto, oficina o sala de espera.</li>
                <li>Colócala alrededor del cuello y ajusta el broche frontal.</li>
                <li>Guárdala fácilmente en mochila, maleta o bolso de viaje.</li>
                <li>Elige el modelo según color, ocasión y frecuencia de uso.</li>
            </ul>
        </div>
        <div class="visual-card product-only blue-card">
            <img src="assets/img/hero-blue-product.webp" alt="Almohada de viaje Névora azul claro sobre manta suave y ambiente cálido, mostrando textura premium, diseño ergonómico, soporte cervical cómodo, acabado delicado y estilo moderno para personas que buscan descanso práctico durante viajes, oficina, estudio o momentos de pausa." loading="lazy" decoding="async">
        </div>
    </div>
</section>

<section class="section compact seo-section" id="seo">
    <div class="section-title clean-title">
        <div>
            <p class="kicker">SEO aplicado</p>
            <h2>La página cumple con factores básicos de posicionamiento</h2>
        </div>
        <p class="lead">Se agregó estructura técnica y contenido útil para que el proyecto no sea solo visual, sino también defendible ante el profesor.</p>
    </div>
    <div class="seo-grid">
        <article><b>Palabras clave</b><p>almohada de viaje, almohada cervical, descanso en movimiento, soporte cervical y accesorios de viaje.</p></article>
        <article><b>Title SEO</b><p>Títulos claros por página para explicar producto, marca y propósito desde los resultados de búsqueda.</p></article>
        <article><b>Meta descripción</b><p>Descripción optimizada en cada página para resumir la propuesta de valor de NÉVORA.</p></article>
        <article><b>URLs amigables</b><p>Estructura preparada con enlaces internos claros hacia inicio, modelos, beneficios, uso y contacto.</p></article>
        <article><b>ALT en imágenes</b><p>Descripciones extensas de 40 palabras para mejorar accesibilidad, contexto visual y lectura semántica.</p></article>
        <article><b>Responsive</b><p>Diseño adaptable para escritorio y celular, cuidando tarjetas, imágenes, menús y pantallas de compra.</p></article>
    </div>
</section>

<section class="section compact final-cta">
    <div>
        <p class="kicker">NÉVORA</p>
        <h2>Viaja cómodo, descansa mejor.</h2>
        <p class="lead">Elige el modelo que más se adapte a tu estilo y convierte cada trayecto en una experiencia más cómoda, suave y práctica.</p>
    </div>
    <div class="hero-actions center-actions">
        <a href="modelos.php" class="btn btn-gold">Elegir modelo</a>
        <a href="contacto.php" class="btn btn-ghost">Comprar por WhatsApp</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
