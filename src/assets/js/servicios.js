// Importamos el archivo principal de estilos.
import "../scss/servicios.scss";
import "./resources/_global.js";

import { nav02 } from "./resources/_nav02.js";
import { moduloCarrito01 } from "./resources/_moduloCarrito01.js";
import { moduloAnimar01 } from "./resources/_moduloAnimar01.js";
import { artProducto01 } from "./resources/_artProducto01.js";

document.addEventListener("DOMContentLoaded", () => {
    nav02();
    moduloCarrito01();
    artProducto01();
    moduloAnimar01({
        selector: ".header01-bis__content > *, .sect02-bis__mosaico > *, .sect02-bis__cabecera",
    });
});
