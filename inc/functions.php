<?php
/** Escapa texto para imprimirlo de forma segura en HTML. */
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Enlace directo a WhatsApp con mensaje prellenado. */
function wa_link(array $site, ?string $mensaje = null): string
{
    $numero = preg_replace('/\D/', '', $site['whatsapp']);
    $texto  = $mensaje ?? $site['whatsapp_mensaje'];
    return 'https://wa.me/' . $numero . '?text=' . rawurlencode($texto);
}

/** Enlace mailto con asunto prellenado. */
function mail_link(array $site, string $asunto = 'Consulta desde la página web'): string
{
    return 'mailto:' . $site['email'] . '?subject=' . rawurlencode($asunto);
}

/** Elementos del menú según el plan (una página o multipágina). */
function nav_items(array $site): array
{
    if ($site['multipagina']) {
        return [
            'inicio'    => 'Inicio',
            'servicios' => 'Servicios',
            'nosotros'  => 'Nosotros',
            'faq'       => 'Preguntas frecuentes',
            'contacto'  => 'Contacto',
        ];
    }
    return [
        'servicios' => 'Servicios',
        'nosotros'  => 'Nosotros',
        'contacto'  => 'Contacto',
    ];
}

/** URL de cada elemento del menú. */
function nav_url(array $site, string $clave): string
{
    if ($clave === 'inicio') {
        return '/';
    }
    if ($site['multipagina']) {
        return '/paginas/' . $clave . '.php';
    }
    return '/#' . $clave;
}
