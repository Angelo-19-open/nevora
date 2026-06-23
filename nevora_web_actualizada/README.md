# Névora Web - Versión mejorada

Cambios incluidos:

- Barra de navegación estática/sticky en la parte superior.
- Páginas independientes para Inicio, Modelos, Beneficios, Uso y Contacto.
- Más contenido llamativo en cada sección del menú.
- Catálogo ampliado con nuevos modelos y colores:
  - Névora Mocha
  - Névora Rosé
  - Névora Sage Mist
  - Névora Graphite
  - Névora Kids Dream
  - Pack Névora Duo
- Filtros dinámicos por categoría en `modelos.php`.
- Comparador rápido de modelos.
- Secciones nuevas de colecciones, perfiles, pasos de uso y preguntas frecuentes.
- Logo oficial integrado en cabecera, footer y páginas internas.
- Ajustes responsive para móvil, tarjetas, formularios y navegación.

## Uso

Coloca la carpeta en `htdocs` de XAMPP y abre:

`http://localhost/nevora_web_actualizada/`

## Corrección responsive + SEO

Cambios agregados:
- Confirmación de compra (`success.php`) reorganizada para que la imagen no se corte en celular.
- Ajuste de cuadros internos y hero de páginas como `uso.php`, evitando que las tarjetas se deformen en pantallas grandes o móviles.
- Meta title, meta description, keywords, canonical, Open Graph y Twitter Cards en `includes/header.php`.
- Datos estructurados JSON-LD para Organization, WebSite y Product.
- `robots.txt` y `sitemap.xml` agregados.
- `.htaccess` con URLs amigables y reglas básicas de caché/compresión.
- Se mantuvieron textos ALT descriptivos en imágenes para mejorar SEO y accesibilidad.

Checklist SEO cubierto:
1. Palabras clave.
2. Title SEO.
3. Meta description.
4. URLs amigables.
5. Texto ALT en imágenes.
6. Mejoras de velocidad por caché/compresión.
7. Contenido de calidad por páginas: modelos, beneficios, uso y contacto.
8. Diseño responsive.
9. Enlaces internos entre páginas.
10. Sitemap XML.
