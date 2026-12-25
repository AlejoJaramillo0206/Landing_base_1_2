<?php
require_once __DIR__ . '/../inc/site.php';
$page_title = 'Contacto | ' . $site['nombre'];
$page_desc  = 'Contáctanos por WhatsApp, correo o con el formulario.';
$current    = 'contacto';
$estado     = $_GET['estado'] ?? '';
require __DIR__ . '/../inc/header.php';
?>
<main id="contenido">
    <section class="seccion">
        <div class="contenedor dos-col dos-col-form">
            <div>
                <h1>Contacto</h1>

                <?php if ($estado === 'enviado'): ?>
                    <p class="aviso aviso-ok" role="status">Mensaje enviado. Te responderemos pronto.</p>
                <?php elseif ($estado === 'invalido'): ?>
                    <p class="aviso aviso-error" role="alert">Revisa los datos: el nombre, un correo válido y un mensaje de al menos 10 caracteres son obligatorios.</p>
                <?php elseif ($estado === 'error'): ?>
                    <p class="aviso aviso-error" role="alert">No pudimos enviar el mensaje. Inténtalo de nuevo o escríbenos por WhatsApp.</p>
                <?php endif; ?>

                <form id="form-contacto" action="/api/contacto.php" method="post" novalidate>
                    <div class="campo">
                        <label for="nombre">Nombre</label>
                        <input id="nombre" name="nombre" type="text" autocomplete="name" maxlength="100" required>
                    </div>
                    <div class="campo">
                        <label for="correo">Correo electrónico</label>
                        <input id="correo" name="correo" type="email" autocomplete="email" required>
                    </div>
                    <div class="campo">
                        <label for="telefono">Teléfono (opcional)</label>
                        <input id="telefono" name="telefono" type="tel" autocomplete="tel" maxlength="30">
                    </div>
                    <div class="campo">
                        <label for="mensaje">Mensaje</label>
                        <textarea id="mensaje" name="mensaje" rows="5" minlength="10" maxlength="2000" required></textarea>
                    </div>

                    <!-- Campo trampa para bots: las personas no lo ven -->
                    <div class="trampa" aria-hidden="true">
                        <label for="sitio_web">No llenar este campo</label>
                        <input id="sitio_web" name="sitio_web" type="text" tabindex="-1" autocomplete="off">
                    </div>

                    <button class="btn btn-principal" type="submit">Enviar mensaje</button>
                </form>
            </div>

            <aside class="contacto-directo">
                <h2>Contacto directo</h2>
                <p><a class="btn btn-wa" href="<?= e(wa_link($site)) ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a></p>
                <p><a href="<?= e(mail_link($site)) ?>"><?= e($site['email']) ?></a></p>
                <p><?= e($site['telefono_visible']) ?></p>
                <p><?= e($site['direccion']) ?></p>
                <p><?= e($site['horario']) ?></p>
            </aside>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../inc/footer.php'; ?>
