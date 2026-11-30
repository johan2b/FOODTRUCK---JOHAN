<?php

// Menús de la carta: cualquier hamburguesa de App/config/carta.php con papas y
// una bebida, por un suplemento fijo.
// - Las vistas de la carta (es/eu) pintan el botón "Pedir menú" y sus opciones.
// - En el carrito, cada menú es una línea con id "<hamburguesa>--menu-<bebida>"
//   (p. ej. "forajido--menu-agua").
// - App/app/artForm02.php recalcula su precio: hamburguesa + suplemento.
// Precios en céntimos, como en carta.php.
return [
    "suplemento" => 400,
    // %1$s: nombre de la hamburguesa. %2$s: acompañamiento de la opción.
    "nombre" => [
        "es" => 'Menú %1$s (%2$s)',
        "eu" => '%1$s menua (%2$s)',
    ],
    "opciones" => [
        "refresco" => [
            "es" => "papas + refresco",
            "eu" => "patatak + freskagarria",
        ],
        "agua" => [
            "es" => "papas + agua",
            "eu" => "patatak + ura",
        ],
    ],
];
