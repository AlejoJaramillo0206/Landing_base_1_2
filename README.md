# Plantilla base: Landing Page (Planes 1 y 2)

HTML + CSS + JavaScript en el frontend y PHP para los includes y el formulario.

## Probar en tu computador

Necesitas PHP instalado (`php -v`). Desde la carpeta del proyecto:

```bash
php -S localhost:8000
```

Abre http://localhost:8000. (La extensión Live Server de VS Code no ejecuta PHP.)

## Para cada cliente

1. Edita **`inc/site.php`**: nombre, WhatsApp, correo, redes y el modo del sitio.
   - `'multipagina' => true`  -> Plan 2 (inicio + subpáginas)
   - `'multipagina' => false` -> Plan 1 (una sola página; borra la carpeta `paginas/` y `api/`)
2. Cambia los colores en `css/styles.css` (bloque `:root`).
3. Sustituye los marcadores `.ph` por fotos reales: `<img src="/img/foto.jpg" alt="Descripción">`.
4. Reemplaza `tudominio.com` en `robots.txt` y `sitemap.xml`.
5. En `inc/site.php`, `email_remitente` debe ser un correo de **tu dominio** (créalo en Hostinger) para que el formulario no caiga en spam.

## Publicar en Hostinger

hPanel -> Sitio web -> Avanzado -> Git -> conectar GitHub. Cada `git push` despliega el sitio.

Los enlaces usan rutas desde la raíz (`/css/styles.css`), así que el sitio debe estar en la raíz del dominio.
