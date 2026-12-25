<?php
require_once __DIR__ . '/inc/site.php';
$page_title = $site['nombre'] . ' | ' . $site['slogan'];
$page_desc  = $site['descripcion'];
$current    = 'inicio';
require __DIR__ . '/inc/header.php';
?>
<main id="contenido">

    <section class="hero">
        <div class="contenedor hero-grid">
            <div>
                <h1><?= e($site['slogan']) ?></h1>
                <p class="lead">
                    Explica en dos líneas qué ofreces, a quién le sirve y por qué
                    elegirte. Reemplaza este texto con el mensaje del negocio.
                </p>
                <div class="acciones">
                    <a class="btn btn-wa" href="<?= e(wa_link($site)) ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
                    <a class="btn btn-borde" href="<?= e(mail_link($site)) ?>">Enviar un correo</a>
                </div>
            </div>
            <div class="ph" role="img" aria-label="Imagen principal del negocio">
                Imagen principal<br><small>img/hero.jpg</small>
            </div>
        </div>
    </section>

    <section class="seccion" id="servicios">
        <div class="contenedor">
            <h2>Servicios</h2>
            <p class="intro">Una frase que resuma lo que puedes resolverle al cliente.</p>

            <div class="servicios">
                <article class="servicio">
                    <h3>Servicio uno</h3>
                    <p>Describe qué incluye y qué problema resuelve, en una o dos frases.</p>
                </article>
                <article class="servicio">
                    <h3>Servicio dos</h3>
                    <p>Describe qué incluye y qué problema resuelve, en una o dos frases.</p>
                </article>
                <article class="servicio">
                    <h3>Servicio tres</h3>
                    <p>Describe qué incluye y qué problema resuelve, en una o dos frases.</p>
                </article>
            </div>

            <?php if ($site['multipagina']): ?>
                <p class="mas"><a href="<?= e(nav_url($site, 'servicios')) ?>">Ver todos los servicios</a></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="seccion seccion-suave" id="nosotros">
        <div class="contenedor dos-col">
            <div class="ph" role="img" aria-label="Foto del equipo o del negocio">
                Foto del equipo<br><small>img/nosotros.jpg</small>
            </div>
            <div>
                <h2>Quiénes somos</h2>
                <p>
                    Cuenta en pocas líneas la historia del negocio, cuánto tiempo
                    lleva funcionando y qué lo diferencia de la competencia.
                </p>
                <?php if ($site['multipagina']): ?>
                    <p class="mas"><a href="<?= e(nav_url($site, 'nosotros')) ?>">Conocer más sobre nosotros</a></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="seccion" id="galeria">
        <div class="contenedor">
            <h2>Nuestro trabajo</h2>
            <div class="galeria">
                <div class="ph" role="img" aria-label="Foto 1">Foto 1</div>
                <div class="ph" role="img" aria-label="Foto 2">Foto 2</div>
                <div class="ph" role="img" aria-label="Foto 3">Foto 3</div>
            </div>
        </div>
    </section>

    <section class="banda" id="contacto">
        <div class="contenedor banda-grid">
            <div>
                <h2>¿Hablamos?</h2>
                <p>Escríbenos y te respondemos en el horario de atención.</p>
            </div>
            <div class="acciones">
                <a class="btn btn-wa" href="<?= e(wa_link($site)) ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
                <a class="btn btn-claro" href="<?= e(mail_link($site)) ?>">Enviar un correo</a>
                <?php if ($site['multipagina']): ?>
                    <a class="btn btn-claro" href="<?= e(nav_url($site, 'contacto')) ?>">Formulario de contacto</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
