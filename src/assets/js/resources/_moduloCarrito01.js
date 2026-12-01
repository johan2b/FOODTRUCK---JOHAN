// moduloCarrito01: carrito de hamburguesas para llevar.
// - Cada producto de la página es un [data-carrito-producto] (con data-carrito-id,
//   -nombre y -precio) con un botón [data-carrito-anadir] y, opcionalmente, un
//   selector [data-carrito-selector] (− cantidad +) que sustituye al botón
//   mientras el producto está en el carrito.
// - Los menús son líneas propias: "<hamburguesa>--menu-<bebida>" (App/config/menu.php).
// - Guarda las líneas en localStorage para conservarlas entre páginas y pestañas.
// - Panel <dialog> con cantidades (+, −, eliminar) y total.
// - Cada línea muestra la miniatura de su hamburguesa clonando <template data-carrito-dibujo="id">.
//   Los menús añaden las patatas y su bebida (moduloAcompanante01) clonando
//   <template data-carrito-acompanante="papas"> y el de la bebida de su id.
// - En el formulario de pedidos ([data-carrito-pedido], o ?pedido=llevar en eventos)
//   marca el motivo "llevar" si existe, rellena el campo oculto
//   "pedido" y muestra el resumen. El servidor recalcula los precios con
//   App/config/carta.php: el precio del navegador solo sirve para mostrarlo.

const CLAVE = "elForajido.carrito";
const MAXIMO = 20;
// El carrito guardado caduca un día después del último cambio (localStorage no
// caduca solo). Se guarda como { caduca: <ms>, lineas: [...] }.
const DURACION = 24 * 60 * 60 * 1000;

function leer() {
    try {
        const guardado = JSON.parse(window.localStorage.getItem(CLAVE) ?? "null");
        // Sin fecha (formato antiguo) o caducado: se descarta.
        const vigente = guardado && Number.isFinite(guardado.caduca) && guardado.caduca > Date.now();

        if (!vigente) {
            window.localStorage.removeItem(CLAVE);
            return [];
        }

        const datos = guardado.lineas;
        return Array.isArray(datos)
            ? datos.filter(
                  (l) =>
                      l &&
                      typeof l.id === "string" &&
                      typeof l.nombre === "string" &&
                      Number.isFinite(l.precio) &&
                      Number.isInteger(l.cantidad) &&
                      l.cantidad > 0 &&
                      l.cantidad <= MAXIMO,
              )
            : [];
    } catch {
        return [];
    }
}

function guardar(lineas) {
    try {
        if (lineas.length === 0) {
            window.localStorage.removeItem(CLAVE);
        } else {
            window.localStorage.setItem(CLAVE, JSON.stringify({ caduca: Date.now() + DURACION, lineas }));
        }
    } catch {
        // Sin almacenamiento (modo privado estricto): el carrito vive solo en esta página.
    }
}

const rellenar = (plantilla, valor) => plantilla.replace("%s", valor);

// "forajido--menu-agua" → "forajido": la miniatura es la de la hamburguesa.
const hamburguesaDe = (id) => id.split("--")[0];

// "forajido--menu-agua" → "agua"; null si la línea no es un menú.
const bebidaDe = (id) => id.match(/--menu-(.+)$/)?.[1] ?? null;

// Datos del producto: del contenedor [data-carrito-producto] o del propio botón.
const datosProducto = (elemento) => {
    const origen = elemento.closest("[data-carrito-producto]") ?? elemento;
    const precio = Number.parseFloat(origen.dataset.carritoPrecio);

    return origen.dataset.carritoId && Number.isFinite(precio)
        ? { id: origen.dataset.carritoId, nombre: origen.dataset.carritoNombre ?? "", precio }
        : null;
};

export function moduloCarrito01(root = document) {
    const carrito = root.querySelector("[data-carrito]");

    if (!carrito || carrito.dataset.carritoReady) {
        return;
    }

    carrito.dataset.carritoReady = "true";

    const textos = carrito.dataset;
    const panel = carrito.querySelector("dialog");
    const abrir = carrito.querySelector("[data-carrito-abrir]");
    const contador = carrito.querySelector("[data-carrito-contador]");
    const lista = carrito.querySelector("[data-carrito-lista]");
    const vacio = carrito.querySelector("[data-carrito-vacio]");
    const pie = carrito.querySelector("[data-carrito-pie]");
    const total = carrito.querySelector("[data-carrito-total]");
    const aviso = carrito.querySelector("[data-carrito-aviso]");
    const plantilla = carrito.querySelector("[data-carrito-plantilla]");
    const moneda = new Intl.NumberFormat(textos.idioma === "eu" ? "eu-ES" : "es-ES", {
        style: "currency",
        currency: "EUR",
    });

    let lineas = leer();
    let temporizadorAviso = null;

    // Clona una plantilla de dibujo y devuelve su elemento raíz (o null).
    const clonarDibujo = (selector, clase) => {
        const plantillaDibujo = carrito.querySelector(selector);
        const dibujo = plantillaDibujo?.content.firstElementChild?.cloneNode(true) ?? null;
        dibujo?.classList.add(clase);
        return dibujo;
    };

    // Miniatura de una línea: la hamburguesa y, si es un menú, un bodegón con
    // las patatas detrás a la izquierda y la bebida pedida detrás a la derecha.
    const miniaturaDe = (id) => {
        const hamburguesa = clonarDibujo(
            `[data-carrito-dibujo="${CSS.escape(hamburguesaDe(id))}"]`,
            "moduloCarrito01__burger",
        );
        const bebida = bebidaDe(id);

        if (!hamburguesa || !bebida) {
            return hamburguesa;
        }

        const menu = document.createElement("div");
        menu.className = "moduloCarrito01__menu";
        menu.append(
            ...[
                clonarDibujo('[data-carrito-acompanante="papas"]', "moduloCarrito01__papas"),
                clonarDibujo(`[data-carrito-acompanante="${CSS.escape(bebida)}"]`, "moduloCarrito01__bebida"),
                hamburguesa,
            ].filter(Boolean),
        );
        return menu;
    };

    const formato = (euros) => moneda.format(euros);
    const unidades = () => lineas.reduce((suma, l) => suma + l.cantidad, 0);
    const importe = () => lineas.reduce((suma, l) => suma + l.precio * l.cantidad, 0);

    // Formulario de pedidos o de eventos (solo existe en esas vistas)
    const formulario = document.querySelector("#idForAjax");
    const campoPedido = formulario?.querySelector('[name="pedido"]');
    const resumen = formulario?.querySelector("[data-carrito-resumen]");
    const esPedido =
        formulario?.hasAttribute("data-carrito-pedido") || new URLSearchParams(window.location.search).get("pedido") === "llevar";

    const pintarResumen = () => {
        if (!formulario || !campoPedido || !resumen) {
            return;
        }

        const activo = esPedido && lineas.length > 0;
        resumen.hidden = !activo;
        campoPedido.value = activo ? JSON.stringify(lineas.map(({ id, cantidad }) => ({ id, cantidad }))) : "";

        if (!activo) {
            return;
        }

        const listaResumen = resumen.querySelector("[data-carrito-resumen-lista]");
        listaResumen.replaceChildren(
            ...lineas.map((l) => {
                const item = document.createElement("li");
                item.textContent = `${l.cantidad} × ${l.nombre} · ${formato(l.precio * l.cantidad)}`;
                return item;
            }),
        );
        resumen.querySelector("[data-carrito-resumen-total]").textContent = formato(importe());
    };

    const pintar = () => {
        const cantidad = unidades();

        contador.textContent = String(cantidad);
        contador.hidden = cantidad === 0;
        abrir.setAttribute("aria-label", rellenar(textos.textoAbrir, cantidad));
        vacio.hidden = lineas.length > 0;
        pie.hidden = lineas.length === 0;
        total.textContent = formato(importe());

        lista.replaceChildren(
            ...lineas.map((linea) => {
                const item = plantilla.content.firstElementChild.cloneNode(true);
                item.dataset.id = linea.id;
                const miniatura = miniaturaDe(linea.id);
                if (miniatura) {
                    item.querySelector('[data-campo="miniatura"]').append(miniatura);
                }
                item.querySelector('[data-campo="nombre"]').textContent = linea.nombre;
                item.querySelector('[data-campo="unitario"]').textContent = formato(linea.precio);
                item.querySelector('[data-campo="cantidad"]').textContent = String(linea.cantidad);
                item.querySelector('[data-campo="cantidad"]').setAttribute(
                    "aria-label",
                    rellenar(textos.textoCantidad, linea.nombre),
                );
                item.querySelector('[data-campo="subtotal"]').textContent = formato(linea.precio * linea.cantidad);
                item.querySelector('[data-accion="mas"]').setAttribute("aria-label", rellenar(textos.textoAumentar, linea.nombre));
                item.querySelector('[data-accion="mas"]').disabled = linea.cantidad >= MAXIMO;
                item.querySelector('[data-accion="menos"]').setAttribute(
                    "aria-label",
                    rellenar(textos.textoDisminuir, linea.nombre),
                );
                item.querySelector('[data-accion="eliminar"]').setAttribute(
                    "aria-label",
                    rellenar(textos.textoEliminar, linea.nombre),
                );
                return item;
            }),
        );

        pintarResumen();
        pintarProductos();
    };

    // Productos de la página: botón "Añadir" si no está en el carrito; si está,
    // el selector con su cantidad.
    const productos = [...document.querySelectorAll("[data-carrito-producto]")];

    const pintarProductos = () => {
        productos.forEach((producto) => {
            const selector = producto.querySelector("[data-carrito-selector]");

            if (!selector) {
                return;
            }

            const cantidad = lineas.find((l) => l.id === producto.dataset.carritoId)?.cantidad ?? 0;
            producto.querySelector("[data-carrito-anadir]").hidden = cantidad > 0;
            selector.hidden = cantidad === 0;
            selector.querySelector("[data-carrito-unidades]").textContent = String(cantidad);
            selector.querySelector("[data-carrito-mas]").disabled = cantidad >= MAXIMO;
        });
    };

    const cambiarCantidad = (id, diferencia) => {
        const linea = lineas.find((l) => l.id === id);

        if (!linea) {
            return;
        }

        linea.cantidad = Math.min(linea.cantidad + diferencia, MAXIMO);
        lineas = lineas.filter((l) => l.cantidad > 0);
        actualizar();
    };

    const actualizar = () => {
        guardar(lineas);
        pintar();
    };

    const avisar = (mensaje) => {
        aviso.textContent = mensaje;
        aviso.classList.add("is-visible");
        window.clearTimeout(temporizadorAviso);
        temporizadorAviso = window.setTimeout(() => aviso.classList.remove("is-visible"), 2200);
    };

    const anadir = ({ id, nombre, precio }) => {
        const linea = lineas.find((l) => l.id === id);

        if (linea) {
            linea.cantidad = Math.min(linea.cantidad + 1, MAXIMO);
        } else {
            lineas.push({ id, nombre, precio, cantidad: 1 });
        }

        actualizar();
        avisar(rellenar(textos.textoAnadido, nombre));
        // Reinicia la animación del contador
        abrir.classList.remove("is-bote");
        void abrir.offsetWidth;
        abrir.classList.add("is-bote");
    };

    // Botones "Añadir" de la página
    document.querySelectorAll("[data-carrito-anadir]").forEach((boton) => {
        boton.addEventListener("click", () => {
            const producto = datosProducto(boton);

            if (!producto) {
                return;
            }

            anadir(producto);
            boton.classList.add("is-anadido");
            window.setTimeout(() => boton.classList.remove("is-anadido"), 900);

            // El botón se oculta: el foco pasa al "+" del selector.
            if (boton.hidden) {
                boton.closest("[data-carrito-producto]")?.querySelector("[data-carrito-mas]")?.focus();
            }
        });
    });

    // Selectores − / + de la página
    productos.forEach((producto) => {
        producto.querySelector("[data-carrito-mas]")?.addEventListener("click", () => {
            cambiarCantidad(producto.dataset.carritoId, 1);
        });

        producto.querySelector("[data-carrito-menos]")?.addEventListener("click", () => {
            cambiarCantidad(producto.dataset.carritoId, -1);

            // Al llegar a 0 vuelve el botón "Añadir": el foco pasa a él.
            const boton = producto.querySelector("[data-carrito-anadir]");
            if (!boton.hidden) {
                boton.focus();
            }
        });
    });

    // Cantidades dentro del panel (delegación)
    lista.addEventListener("click", (evento) => {
        const boton = evento.target.closest("[data-accion]");
        const item = boton?.closest("[data-id]");
        const linea = item && lineas.find((l) => l.id === item.dataset.id);

        if (!linea) {
            return;
        }

        if (boton.dataset.accion === "mas") {
            linea.cantidad = Math.min(linea.cantidad + 1, MAXIMO);
        } else if (boton.dataset.accion === "menos") {
            linea.cantidad -= 1;
        } else if (boton.dataset.accion === "eliminar") {
            linea.cantidad = 0;
        }

        const indice = lineas.indexOf(linea);
        lineas = lineas.filter((l) => l.cantidad > 0);
        actualizar();

        // Mantiene el foco en la misma línea o en la siguiente tras eliminar
        const destino =
            lista.querySelector(`[data-id="${CSS.escape(linea.id)}"] [data-accion="${boton.dataset.accion}"]`) ??
            lista.children[Math.min(indice, lista.children.length - 1)]?.querySelector("[data-accion]") ??
            carrito.querySelector("[data-carrito-cerrar]");
        destino?.focus();
    });

    // Abrir y cerrar el panel
    abrir.addEventListener("click", () => {
        panel.showModal();
        abrir.setAttribute("aria-expanded", "true");
    });

    carrito.querySelector("[data-carrito-cerrar]").addEventListener("click", () => panel.close());

    // Clic en el fondo oscuro (fuera del contenido) cierra el panel
    panel.addEventListener("click", (evento) => {
        if (evento.target === panel) {
            panel.close();
        }
    });

    panel.addEventListener("close", () => {
        abrir.setAttribute("aria-expanded", "false");
        abrir.focus();
    });

    // Otra pestaña modificó el carrito
    window.addEventListener("storage", (evento) => {
        if (evento.key === CLAVE) {
            lineas = leer();
            pintar();
        }
    });

    // Preparar el formulario como pedido para llevar
    if (formulario && esPedido && lineas.length > 0) {
        const motivo = formulario.querySelector('[name="motivo"][value="llevar"]');
        const mensaje = formulario.querySelector('[name="mensaje"]');

        if (motivo) {
            motivo.checked = true;
        }

        if (mensaje && mensaje.value.trim() === "") {
            mensaje.value = textos.textoMensaje;
        }

        // _artForm02.js avisa del envío correcto: el pedido ya está hecho.
        formulario.addEventListener("artForm02:enviado", () => {
            if (campoPedido?.value) {
                lineas = [];
                actualizar();
            }
        });
    }

    pintar();
}
