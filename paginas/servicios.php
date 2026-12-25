<?php
require_once __DIR__ . '/../inc/site.php';
$page_title = 'Servicios | ' . $site['nombre'];
$page_desc  = 'Conoce los servicios de ' . $site['nombre'] . '.';
$current    = 'servicios';
require __DIR__ . '/../inc/header.php';
?>
<main id="contenido">
    <section class="seccion">
        <div class="contenedor estrecho">
            <h1>Servicios</h1>
            <p class="intro">Todo lo que ofrecemos, explicado de forma clara.</p>

            <div class="detalle">
                <article>
                    <h2>Servicio uno</h2>
                    <p>Descripción completa: qué incluye, para quién es y cómo se contrata.</p>
                    <p><a href="<?= e(wa_link($site, 'Hola, quiero información sobre el Servicio uno.')) ?>" target="_blank" rel="noopener">Consultar por WhatsApp</a></p>
                </article>
                <article>
                    <h2>Servicio dos</h2>
                    <p>Descripción completa: qué incluye, para quién es y cómo se contrata.</p>
                    <p><a href="<?= e(wa_link($site, 'Hola, quiero información sobre el Servicio dos.')) ?>" target="_blank" rel="noopener">Consultar por WhatsApp</a></p>
                </article>
                <article>
                    <h2>Servicio tres</h2>
                    <p>Descripción completa: qué incluye, para quién es y cómo se contrata.</p>
                    <p><a href="<?= e(wa_link($site, 'Hola, quiero información sobre el Servicio tres.')) ?>" target="_blank" rel="noopener">Consultar por WhatsApp</a></p>
                </article>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../inc/footer.php'; ?>
