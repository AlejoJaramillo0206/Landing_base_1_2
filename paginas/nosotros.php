<?php
require_once __DIR__ . '/../inc/site.php';
$page_title = 'Nosotros | ' . $site['nombre'];
$page_desc  = 'Conoce la historia y el equipo de ' . $site['nombre'] . '.';
$current    = 'nosotros';
require __DIR__ . '/../inc/header.php';
?>
<main id="contenido">
    <section class="seccion">
        <div class="contenedor dos-col">
            <div>
                <h1>Nosotros</h1>
                <p>Cuenta la historia del negocio: cómo empezó, qué lo motiva y a quién atiende.</p>
                <p>Habla de los valores o de la forma de trabajar que el cliente quiere destacar.</p>
            </div>
            <div class="ph" role="img" aria-label="Foto del equipo o del negocio">
                Foto del equipo<br><small>img/nosotros.jpg</small>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../inc/footer.php'; ?>
