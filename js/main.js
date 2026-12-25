(() => {
    'use strict';

    // ----- Menú móvil -----
    const boton = document.querySelector('.nav-toggle');
    const menu  = document.getElementById('menu');

    if (boton && menu) {
        const cerrar = () => {
            menu.classList.remove('abierto');
            boton.setAttribute('aria-expanded', 'false');
        };

        boton.addEventListener('click', () => {
            const abierto = menu.classList.toggle('abierto');
            boton.setAttribute('aria-expanded', String(abierto));
        });

        menu.addEventListener('click', (e) => {
            if (e.target.closest('a')) cerrar();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') cerrar();
        });
    }

    // ----- Formulario de contacto: validación y estado del botón -----
    const form = document.getElementById('form-contacto');

    if (form) {
        form.addEventListener('submit', (e) => {
            if (!form.checkValidity()) {
                e.preventDefault();
                form.reportValidity();
                return;
            }
            const enviar = form.querySelector('button[type="submit"]');
            enviar.disabled = true;
            enviar.textContent = 'Enviando…';
        });
    }
})();
