<?php
require_once __DIR__ . '/../inc/site.php';
$page_title = 'Preguntas frecuentes | ' . $site['nombre'];
$page_desc  = 'Respuestas a las preguntas más comunes sobre ' . $site['nombre'] . '.';
$current    = 'faq';

// Edita aquí las preguntas y respuestas.
$preguntas = [
    ['¿Cómo puedo hacer un pedido o solicitar un servicio?', 'Escríbenos por WhatsApp o al correo y te indicamos los pasos.'],
    ['¿Cuáles son los medios de pago?',                     'Escribe aquí los medios de pago que acepta el negocio.'],
    ['¿Hacen envíos o visitas a domicilio?',                'Indica las zonas de cobertura y los tiempos aproximados.'],
    ['¿Cuál es el horario de atención?',                    $site['horario']],
];
require __DIR__ . '/../inc/header.php';
?>
<main id="contenido">
    <section class="seccion">
        <div class="contenedor estrecho">
            <h1>Preguntas frecuentes</h1>
            <div class="faq">
                <?php foreach ($preguntas as [$pregunta, $respuesta]): ?>
                    <details>
                        <summary><?= e($pregunta) ?></summary>
                        <p><?= e($respuesta) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
            <p class="mas">¿Tienes otra duda? <a href="<?= e(wa_link($site)) ?>" target="_blank" rel="noopener">Escríbenos por WhatsApp</a>.</p>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../inc/footer.php'; ?>
