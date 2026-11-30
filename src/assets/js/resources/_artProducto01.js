// artProducto01: despliega las opciones del menú de cada ficha.
// - [data-artproducto01-menu] es el botón "Pedir menú"; su aria-controls apunta
//   al bloque de opciones, que empieza con [hidden].
// - Añadir cada opción al carrito lo gestiona moduloCarrito01 ([data-carrito-producto]).

export function artProducto01(root = document) {
    root.querySelectorAll("[data-artproducto01-menu]").forEach((boton) => {
        const opciones = document.getElementById(boton.getAttribute("aria-controls"));

        if (!opciones || boton.dataset.artproducto01Ready) {
            return;
        }

        boton.dataset.artproducto01Ready = "true";

        boton.addEventListener("click", () => {
            const abrir = boton.getAttribute("aria-expanded") !== "true";

            boton.setAttribute("aria-expanded", String(abrir));
            opciones.hidden = !abrir;

            if (abrir) {
                opciones.querySelector("button:not([hidden])")?.focus();
            }
        });
    });
}
