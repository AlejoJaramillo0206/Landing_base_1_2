<?php
/**
 * DATOS DEL NEGOCIO
 * Para cada cliente edita SOLO este archivo: nombre, contacto y redes.
 * Todo el sitio (menú, botones, pie de página, SEO) se actualiza solo.
 */
$site = [
    // Modo del sitio: true = Plan 2 (página principal + subpáginas)
    //                 false = Plan 1 (una sola página con scroll)
    'multipagina' => true,

    'nombre'      => 'Nombre del Negocio',
    'slogan'      => 'Una frase corta que diga qué haces y para quién',
    'descripcion' => 'Descripción para Google: qué ofreces y dónde, en menos de 155 caracteres.',
    'dominio'     => 'https://www.tudominio.com',   // sin barra al final

    // WhatsApp: con indicativo de país, sin "+", espacios ni guiones
    'whatsapp'         => '573104500391',
    'whatsapp_mensaje' => 'Hola, vi su página web y quiero más información.',

    'email'            => 'contacto@tudominio.com',   // donde llegan los mensajes
    'email_remitente'  => 'no-reply@tudominio.com',   // debe ser un correo de TU dominio
    'telefono_visible' => '+57 310 450 0391',              // cómo se muestra en la web
    'direccion'        => 'Ciudad, Colombia',
    'horario'          => 'Lunes a viernes, 8:00 a. m. a 6:00 p. m.',

    // Deja vacío ('') lo que el cliente no tenga
    'redes' => [
        'Instagram' => 'https://instagram.com/usuario',
        'Facebook'  => 'https://facebook.com/usuario',
        'TikTok'    => '',
    ],
];
