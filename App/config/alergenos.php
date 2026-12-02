<?php

// Tabla de alérgenos de la carta (Reglamento UE 1169/2011, 14 alérgenos).
// - scripts/alergenos-pdf.mjs genera con estos datos los PDF es/eu en
//   public/assets/docs/ (npm run alergenos). Volver a generarlos tras cada cambio.
// - Las vistas de la carta (es/eu) enlazan el PDF de su idioma.
//
// BORRADOR: deducido de los ingredientes que muestra la carta, SIN validar con
// las recetas ni las fichas de los proveedores. Mientras "confirmado" sea false,
// el PDF lleva el aviso de borrador y el enlace se presenta como provisional.
// Cuando cocina lo valide: corregir "contiene", vaciar "confirmar", poner
// "confirmado" => true y la fecha de "revision", y regenerar los PDF.
return [
    "confirmado" => false,
    "revision" => "2026-12-02",

    // Orden y nombres del anexo II del Reglamento 1169/2011.
    "alergenos" => [
        "gluten" => ["es" => "Gluten", "eu" => "Glutena"],
        "crustaceos" => ["es" => "Crustáceos", "eu" => "Krustazeoak"],
        "huevo" => ["es" => "Huevo", "eu" => "Arrautza"],
        "pescado" => ["es" => "Pescado", "eu" => "Arraina"],
        "cacahuetes" => ["es" => "Cacahuetes", "eu" => "Kakahueteak"],
        "soja" => ["es" => "Soja", "eu" => "Soja"],
        "leche" => ["es" => "Leche", "eu" => "Esnea"],
        "frutos_cascara" => ["es" => "Frutos de cáscara", "eu" => "Fruitu lehorrak"],
        "apio" => ["es" => "Apio", "eu" => "Apioa"],
        "mostaza" => ["es" => "Mostaza", "eu" => "Ziapea"],
        "sesamo" => ["es" => "Sésamo", "eu" => "Sesamoa"],
        "sulfitos" => ["es" => "Sulfitos", "eu" => "Sulfitoak"],
        "altramuces" => ["es" => "Altramuces", "eu" => "Lupinuak"],
        "moluscos" => ["es" => "Moluscos", "eu" => "Moluskuak"],
    ],

    // Por hamburguesa (claves de App/config/carta.php):
    // - contiene: se deduce con seguridad del propio ingrediente.
    // - confirmar: depende de la receta o del proveedor (motivo en el comentario).
    "platos" => [
        "forajido" => [
            // Cheddar → leche. Pan brioche → gluten, huevo y leche.
            "contiene" => ["gluten", "huevo", "leche"],
            // Salsa de la casa (huevo, mostaza, soja, sulfitos según receta);
            // semillas del pan (sésamo).
            "confirmar" => ["soja", "mostaza", "sesamo", "sulfitos"],
        ],
        "sheriff" => [
            // Pepper jack → leche. Mayo de chipotle → huevo.
            "contiene" => ["huevo", "leche"],
            // Pan de maíz (suele llevar harina de trigo); mostaza de la mayo;
            // semillas del pan.
            "confirmar" => ["gluten", "mostaza", "sesamo"],
        ],
        "diligencia" => [
            // Pan brioche → gluten, huevo, leche. Cheddar → leche.
            // Aros de cebolla rebozados → gluten.
            "contiene" => ["gluten", "huevo", "leche"],
            // BBQ al bourbon (mostaza, soja, apio, sulfitos, pescado si lleva
            // salsa Worcestershire); bacon (sulfitos); semillas del pan.
            "confirmar" => ["pescado", "soja", "apio", "mostaza", "sesamo", "sulfitos"],
        ],
        "fiebre" => [
            // Doble cheddar → leche. Huevo frito → huevo. Miel y mostaza → mostaza.
            // Pan de patata → gluten.
            "contiene" => ["gluten", "huevo", "leche", "mostaza"],
            // Pepinillos en vinagre (sulfitos); semillas del pan.
            "confirmar" => ["sesamo", "sulfitos"],
        ],
        "coyote" => [
            // Pan integral → gluten.
            "contiene" => ["gluten"],
            // Alioli de lima (huevo si es mayonesa); pan integral (leche,
            // semillas de sésamo); guacamole y brotes sin alérgenos previstos.
            "confirmar" => ["huevo", "leche", "mostaza", "sesamo"],
        ],
    ],
];
