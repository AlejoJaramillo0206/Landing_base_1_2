<?php
require_once __DIR__ . '/site.php';
require_once __DIR__ . '/functions.php';

$page_title = $page_title ?? $site['nombre'];
$page_desc  = $page_desc  ?? $site['descripcion'];
$current    = $current    ?? '';
$canonical  = $site['dominio'] . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
?>
<!DOCTYPE html>
<html lang="es-CO">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($page_desc) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($page_title) ?>">
    <meta property="og:description" content="<?= e($page_desc) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:locale" content="es_CO">
    <link rel="icon" href="/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/css/styles.css">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="saltar" href="#contenido">Saltar al contenido</a>

<header class="cabecera">
    <div class="contenedor cabecera-barra">
        <a class="marca" href="/"><?= e($site['nombre']) ?></a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu">
            Menú
        </button>

        <nav class="nav" id="menu" aria-label="Principal">
            <ul>
                <?php foreach (nav_items($site) as $clave => $etiqueta): ?>
                    <li>
                        <a href="<?= e(nav_url($site, $clave)) ?>"
                           <?= $current === $clave ? 'aria-current="page"' : '' ?>>
                            <?= e($etiqueta) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>
