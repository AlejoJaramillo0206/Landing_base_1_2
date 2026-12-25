<footer class="pie">
    <div class="contenedor pie-grid">
        <div>
            <p class="pie-titulo"><?= e($site['nombre']) ?></p>
            <p><?= e($site['direccion']) ?></p>
            <p><?= e($site['horario']) ?></p>
        </div>
        <div>
            <p class="pie-titulo">Contacto</p>
            <p><a href="<?= e(wa_link($site)) ?>" target="_blank" rel="noopener"><?= e($site['telefono_visible']) ?> (WhatsApp)</a></p>
            <p><a href="<?= e(mail_link($site)) ?>"><?= e($site['email']) ?></a></p>
        </div>
        <?php $redes = array_filter($site['redes']); ?>
        <?php if ($redes): ?>
        <div>
            <p class="pie-titulo">Redes sociales</p>
            <ul class="lista-simple">
                <?php foreach ($redes as $nombre => $url): ?>
                    <li><a href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e($nombre) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
    </div>
    <div class="contenedor pie-legal">
        <p>&copy; <?= date('Y') ?> <?= e($site['nombre']) ?>. Todos los derechos reservados.</p>
    </div>
</footer>

<a class="wa-flotante" href="<?= e(wa_link($site)) ?>" target="_blank" rel="noopener"
   aria-label="Escribir por WhatsApp (se abre en una pestaña nueva)">
    WhatsApp
</a>

<script src="/js/main.js" defer></script>
</body>
</html>
