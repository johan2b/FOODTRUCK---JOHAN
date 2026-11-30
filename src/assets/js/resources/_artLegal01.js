// artLegal01: botón [data-artlegal01-cookies] que vuelve a abrir el panel de
// cookies de cookieLAD (App/includes/cookielad.php). cookieLAD abre su panel con
// su botón flotante #liquidGlart-container; este botón lo pulsa por nosotros.
// El botón empieza oculto (hidden) y solo se muestra cuando ese lanzador existe:
// sin clave de cookieLAD o si su script falla, no se ofrece un botón inútil.

const LANZADOR = "liquidGlart-container";
const ESPERA_MAXIMA_MS = 15000;

export function artLegal01(root = document) {
    const botones = [...root.querySelectorAll("[data-artlegal01-cookies]")].filter((boton) => !boton.dataset.artlegal01Listo);

    if (botones.length === 0) {
        return;
    }

    botones.forEach((boton) => {
        boton.dataset.artlegal01Listo = "true";
        boton.addEventListener("click", () => {
            document.getElementById(LANZADOR)?.click();
        });
    });

    const mostrar = () => {
        if (!document.getElementById(LANZADOR)) {
            return false;
        }

        botones.forEach((boton) => {
            boton.hidden = false;
        });
        return true;
    };

    if (mostrar()) {
        return;
    }

    // cookieLAD se carga con defer y crea su lanzador más tarde.
    const observador = new MutationObserver(() => {
        if (mostrar()) {
            observador.disconnect();
        }
    });
    observador.observe(document.body, { childList: true, subtree: true });
    window.setTimeout(() => observador.disconnect(), ESPERA_MAXIMA_MS);
}
