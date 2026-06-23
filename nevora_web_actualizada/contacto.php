<?php
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Contacto';
$allProducts = products();
$contactSent = false;
$contactErrors = [];
$defaultInterest = $allProducts[0]['name'] ?? 'Névora Classic';
$contactValues = ['name'=>'', 'email'=>'', 'phone'=>'', 'interest'=>$defaultInterest, 'message'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'contact') {
    foreach ($contactValues as $key => $default) {
        $contactValues[$key] = trim((string)($_POST[$key] ?? $default));
    }
    if ($contactValues['name'] === '') $contactErrors[] = 'Ingresa tu nombre.';
    if (!filter_var($contactValues['email'], FILTER_VALIDATE_EMAIL)) $contactErrors[] = 'Ingresa un correo válido.';
    if ($contactValues['message'] === '') $contactErrors[] = 'Escribe tu consulta o pedido.';

    if (!$contactErrors) {
        $contactSent = true;
        $contactValues = ['name'=>'', 'email'=>'', 'phone'=>'', 'interest'=>$defaultInterest, 'message'=>''];
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="section compact page-hero slim-hero">
    <div class="page-hero-copy">
        <p class="kicker">Contáctanos</p>
        <h1>Te ayudamos a elegir tu Névora ideal.</h1>
        <p class="lead">Ahora esta sección tiene más contenido útil: canales, horarios, ayuda por tipo de viaje, preguntas frecuentes y un formulario más completo para la compra simulada.</p>
        <div class="hero-actions small-actions">
            <a href="#formulario" class="btn btn-primary">Enviar consulta</a>
            <a href="modelos.php" class="btn btn-soft">Ver modelos</a>
        </div>
    </div>
    <div class="brand-showcase compact-logo-card product-poster-hero">
        <img src="assets/img/product-mocha-premium.webp" alt="Almohada de viaje Névora Mocha en tono café suave con interior crema, ideal para usuarios que prefieren accesorios cálidos, discretos y elegantes, brindando soporte lateral, textura agradable y comodidad práctica durante viajes ejecutivos o uso diario con estilo moderno sobrio.">
    </div>
</section>

<section class="section compact">
    <div class="section-title">
        <div>
            <p class="kicker">Atención rápida</p>
            <h2>Elige el tipo de ayuda que necesitas</h2>
        </div>
        <p class="lead">Esto guía al usuario antes de escribir, especialmente cuando no sabe qué modelo elegir.</p>
    </div>
    <div class="support-grid">
        <article><span>Modelo</span><h3>Recomendación personalizada</h3><p>Indica si viajas en bus, avión, oficina o familia y te orientamos con el modelo más conveniente.</p></article>
        <article><span>Color</span><h3>Disponibilidad de variantes</h3><p>Consulta colores como Mocha, Rosé, Sage Mist, Graphite, azul, crema o packs combinados.</p></article>
        <article><span>Pedido</span><h3>Ayuda con carrito</h3><p>Te explicamos cantidad, subtotal, envío, pago simulado y confirmación del pedido.</p></article>
        <article><span>Regalo</span><h3>Opciones con mejor presencia</h3><p>Rosé, Lux, Moon Cream, Sleep Kit y Pack Duo son los más fuertes para obsequio.</p></article>
    </div>
</section>

<section class="section compact">
    <div class="contact-layout" id="formulario">
        <div class="contact-copy">
            <p class="kicker">Atención</p>
            <h2>Canales de comunicación</h2>
            <p class="lead">La página de contacto funciona como punto de ayuda para resolver dudas antes de comprar: color, modelo, pack, envío o uso ideal.</p>
            <div class="contact-info-card">
                <div><strong>Correo</strong><span>hola@nevora.com</span></div>
                <div><strong>Instagram</strong><span>@nevoradescanso</span></div>
                <div><strong>Horario</strong><span>Lunes a sábado · 9:00 a.m. - 7:00 p.m.</span></div>
                <div><strong>Respuesta</strong><span>Consultas sobre modelos, colores, packs y pedidos.</span></div>
            </div>
        </div>
        <div class="contact-form-card">
            <?php if ($contactSent): ?>
                <div class="alert success-alert">Mensaje enviado correctamente. Te responderemos pronto ✨</div>
            <?php endif; ?>
            <?php if ($contactErrors): ?>
                <div class="alert">
                    <?php foreach ($contactErrors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>
            <form method="post" action="contacto.php#formulario">
                <input type="hidden" name="form_type" value="contact">
                <div class="form-grid">
                    <label class="form-group"><span>Nombre</span><input class="input" name="name" value="<?= e($contactValues['name']) ?>" placeholder="Tu nombre"></label>
                    <label class="form-group"><span>Correo</span><input class="input" type="email" name="email" value="<?= e($contactValues['email']) ?>" placeholder="correo@email.com"></label>
                    <label class="form-group"><span>Celular</span><input class="input" name="phone" value="<?= e($contactValues['phone']) ?>" placeholder="999 999 999"></label>
                    <label class="form-group"><span>Modelo de interés</span>
                        <select class="select" name="interest">
                            <?php foreach ($allProducts as $product): ?>
                                <option value="<?= e($product['name']) ?>" <?= $contactValues['interest'] === $product['name'] ? 'selected' : '' ?>><?= e($product['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="form-group full"><span>Mensaje</span><textarea name="message" rows="4" placeholder="Cuéntanos qué buscas o qué modelo te interesa...
Ej. quiero una almohada para viaje largo en bus."><?= e($contactValues['message']) ?></textarea></label>
                </div>
                <button class="btn btn-primary full-btn" type="submit">Enviar consulta</button>
            </form>
        </div>
    </div>
</section>

<section class="section compact">
    <div class="split">
        <div class="visual-card product-only">
            <img src="assets/img/product-duo-pack-premium.webp" alt="Pack Névora Duo con dos almohadas de viaje combinadas en colores premium, ideal para parejas, familias o regalos, ofreciendo comodidad compartida, mejor precio por conjunto, soporte cervical suave y una presentación elegante para viajar acompañado en cada trayecto compartido especial.">
        </div>
        <div class="copy-card">
            <p class="kicker">Guía para escribirnos</p>
            <h2>Qué datos ayudan a responder mejor</h2>
            <p class="lead">Mientras más claro sea el mensaje, más rápido se recomienda el modelo correcto.</p>
            <ul class="check-list">
                <li>Indica si viajarás en bus, avión, auto u oficina.</li>
                <li>Comenta si buscas un regalo o uso personal.</li>
                <li>Agrega el color que prefieres: Mocha, Rosé, Sage, Graphite, azul o crema.</li>
                <li>Indica si necesitas una o dos unidades para evaluar packs.</li>
            </ul>
        </div>
    </div>
</section>

<section class="section compact">
    <div class="section-title">
        <div>
            <p class="kicker">Ayuda rápida</p>
            <h2>Qué puedes consultarnos</h2>
        </div>
    </div>
    <div class="persona-grid">
        <article><span>Modelo ideal</span><h3>No sé cuál elegir</h3><p>Te orientamos según viaje corto, viaje largo, regalo, familia o uso diario.</p></article>
        <article><span>Colores</span><h3>Quiero una variante distinta</h3><p>Consulta disponibilidad de azul, crema, mocha, rosé, sage, grafito o packs combinados.</p></article>
        <article><span>Compra</span><h3>Tengo dudas del carrito</h3><p>Podemos ayudarte a revisar cantidad, subtotal, envío y confirmación del pedido.</p></article>
        <article><span>Regalo</span><h3>Busco buena presentación</h3><p>Te recomendamos Sleep Kit, Rosé, Moon Cream, Lux o Pack Duo según la ocasión.</p></article>
    </div>
</section>

<section class="section compact">
    <div class="faq-card">
        <div>
            <p class="kicker">Preguntas frecuentes</p>
            <h2>Antes de escribirnos</h2>
        </div>
        <div class="faq">
            <details open><summary>¿Puedo preguntar por varios modelos?</summary><p>Sí. En el mensaje puedes indicar dos o más modelos para comparar color, precio o uso ideal.</p></details>
            <details><summary>¿La compra es real?</summary><p>El flujo funciona como simulación de tienda: catálogo, carrito, formulario y confirmación del pedido.</p></details>
            <details><summary>¿Puedo pedir recomendación por tipo de viaje?</summary><p>Sí. Escribe si viajarás en bus, avión, oficina, familia o trayecto largo para sugerirte mejor.</p></details>
            <details><summary>¿Hay packs?</summary><p>Sí. Actualmente el catálogo incluye Sleep Kit y Pack Duo como opciones completas.</p></details>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
