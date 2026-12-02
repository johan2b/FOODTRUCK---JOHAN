<?php

return [
    // Solo idiomas con rutas y vistas: uno sin ellas (antes "en") daba error 500.
    "langs" => ["es", "eu"],
    "lang_default" => env("LANG_DEFAULT", "es"),
    "global_routes" => [
        "/showroom" => ["view" => "showroom.php", "resources" => "src/assets/js/showroom.js"],
    ],
    "post_routes" => ["/app/artForm02" => "app/artForm02.php"],
    "routes" => [
        "es" => [
            "/es" => ["view" => "inicio.php", "resources" => "src/assets/js/inicio.js"],
            "/es/quienes-somos" => ["view" => "quienessomos.php", "resources" => "src/assets/js/quienessomos.js"],
            "/es/eventos" => ["view" => "contacto.php", "resources" => "src/assets/js/contacto.js"],
            "/es/pedidos" => ["view" => "pedidos.php", "resources" => "src/assets/js/pedidos.js"],
            "/es/nuestras-hamburguesas" => ["view" => "servicios.php", "resources" => "src/assets/js/servicios.js"],
            "/es/servicio1" => ["view" => "servicio1.php", "resources" => "src/assets/js/servicio1.js"],
            "/es/servicio2" => ["view" => "servicio2.php", "resources" => "src/assets/js/servicio2.js"],
            "/es/404" => ["view" => "404.php", "resources" => "src/assets/js/404.js"],
            "/es/preguntas-frecuentes" => ["view" => "faq.php", "resources" => "src/assets/js/faq.js"],
            "/es/aviso-legal" => ["view" => "avisolegal.php", "resources" => "src/assets/js/legal.js"],
            "/es/politica-de-privacidad" => ["view" => "privacidad.php", "resources" => "src/assets/js/legal.js"],
            "/es/gestion-de-cookies" => ["view" => "cookies.php", "resources" => "src/assets/js/legal.js"],
        ],
        "eu" => [
            "/eu" => ["view" => "inicio.php", "resources" => "src/assets/js/inicio.js"],
            "/eu/nortzuk-gara" => ["view" => "quienessomos.php", "resources" => "src/assets/js/quienessomos.js"],
            "/eu/ekitaldiak" => ["view" => "contacto.php", "resources" => "src/assets/js/contacto.js"],
            "/eu/eskaerak" => ["view" => "pedidos.php", "resources" => "src/assets/js/pedidos.js"],
            "/eu/gure-hanburgesak" => ["view" => "servicios.php", "resources" => "src/assets/js/servicios.js"],
            "/eu/zerbitzuak/zerbitzua1" => ["view" => "servicio1.php", "resources" => "src/assets/js/servicio1.js"],
            "/eu/zerbitzuak/zerbitzua2" => ["view" => "servicio2.php", "resources" => "src/assets/js/servicio2.js"],
            "/eu/404" => ["view" => "404.php", "resources" => "src/assets/js/404.js"],
            "/eu/ohiko-galderak" => ["view" => "faq.php", "resources" => "src/assets/js/faq.js"],
            "/eu/lege-oharra" => ["view" => "avisolegal.php", "resources" => "src/assets/js/legal.js"],
            "/eu/pribatutasun-politika" => ["view" => "privacidad.php", "resources" => "src/assets/js/legal.js"],
            "/eu/cookieen-kudeaketa" => ["view" => "cookies.php", "resources" => "src/assets/js/legal.js"],
        ],
    ],
];
