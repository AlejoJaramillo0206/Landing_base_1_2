<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/site.php';

const DESTINO_FORM = '/paginas/contacto.php';

function volver(string $estado): never
{
    header('Location: ' . DESTINO_FORM . '?estado=' . $estado);
    exit;
}

/** Quita etiquetas y saltos de línea (evita inyección en cabeceras de correo). */
function limpiar(string $valor): string
{
    return trim(preg_replace('/[\r\n]+/', ' ', strip_tags($valor)));
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    volver('');
}

// Campo trampa: si un bot lo llena, fingimos éxito y no enviamos nada.
if (!empty($_POST['sitio_web'])) {
    volver('enviado');
}

$nombre   = limpiar((string) ($_POST['nombre'] ?? ''));
$correo   = trim((string) ($_POST['correo'] ?? ''));
$telefono = limpiar((string) ($_POST['telefono'] ?? ''));
$mensaje  = trim(strip_tags((string) ($_POST['mensaje'] ?? '')));

if (
    $nombre === '' || mb_strlen($nombre) > 100 ||
    !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
    mb_strlen($mensaje) < 10 || mb_strlen($mensaje) > 2000
) {
    volver('invalido');
}

$asunto = 'Nuevo mensaje desde ' . $site['nombre'];
$cuerpo = "Nombre: {$nombre}\n"
        . "Correo: {$correo}\n"
        . 'Teléfono: ' . ($telefono !== '' ? $telefono : 'No indicado') . "\n\n"
        . "Mensaje:\n{$mensaje}\n";

$cabeceras = [
    'From'         => $site['email_remitente'],
    'Reply-To'     => $correo,
    'Content-Type' => 'text/plain; charset=UTF-8',
];

$enviado = mail(
    $site['email'],
    '=?UTF-8?B?' . base64_encode($asunto) . '?=',
    $cuerpo,
    $cabeceras
);

volver($enviado ? 'enviado' : 'error');
