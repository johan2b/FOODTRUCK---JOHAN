<?php
// Precios y nombres de App/config/carta.php: el controlador del pedido usa el mismo catálogo.
$carta = require app_path("config/carta.php");
$euros = fn(int $centimos): string => number_format($centimos / 100, 2, ",", ".") . " €";
// Menús (papas + bebida por un suplemento): App/config/menu.php. Cada opción es
// otra línea del carrito, con id "<hamburguesa>--menu-<opción>".
$menu = require app_path("config/menu.php");
// Tabla de alérgenos (PDF generado con npm run alergenos): App/config/alergenos.php.
$alergenos = require app_path("config/alergenos.php");
$valor = fn(int $centimos): string => number_format($centimos / 100, 2, ".", "");
// Karta (euskera): cada hamburguesa se pinta con artProducto01. Su foto está en
// public/assets/img/views/burgers/<slug>.webp y "dibujo" es su texto alternativo.
$hamburguesas = [
    [
        "slug" => "forajido",
        "numero" => "01",
        "etiqueta" => null,
        "nombre" => "El Forajido",
        "descripcion" => "Dena hasi zuen klasikoa: arte-egurraren kea, urtzen den gazta eta suaren ondoko gauen zaporea.",
        "ingredientes" => ["Behi ondua 180 g", "Cheddar ketua", "Letxuga", "Tomatea", "Tipula morea", "Etxeko saltsa", "Brioche ogia"],
        "precio" => $euros($carta["forajido"]["centimos"]),
        "valor" => number_format($carta["forajido"]["centimos"] / 100, 2, ".", ""),
        "dibujo" => "El Forajido hanburgesa: letxuga, gazta, tomatea, okela eta tipula",
    ],
    [
        "slug" => "sheriff",
        "numero" => "02",
        "etiqueta" => "Pikantea",
        "nombre" => "Sheriff Picante",
        "descripcion" => "Legea pikantearen bidez ezartzen du. Mexikoko mugan inspiratua: chipotlea, jalapeñoa eta atzera pausorik ez.",
        "ingredientes" => ["Behia 180 g", "Pepper jack", "Jalapeño erreak", "Chipotle maionesa", "Letxuga", "Arto-ogia"],
        "precio" => $euros($carta["sheriff"]["centimos"]),
        "valor" => number_format($carta["sheriff"]["centimos"] / 100, 2, ".", ""),
        "dibujo" => "Sheriff Picante hanburgesa: letxuga, gazta, jalapeñoak, okela eta saltsa pikantea",
    ],
    [
        "slug" => "diligencia",
        "numero" => "03",
        "etiqueta" => "Eskatuena",
        "nombre" => "La Diligencia",
        "descripcion" => "Bidaia luzerako. Bourbon-barbakoa, bacon kurruskaria eta tipula-eraztunak, bideko kantinetan bezala.",
        "ingredientes" => ["Behi bikoitza 2×120 g", "Bacon ketua", "Tipula-eraztunak", "Bourbon BBQ", "Cheddarra", "Brioche ogia"],
        "precio" => $euros($carta["diligencia"]["centimos"]),
        "valor" => number_format($carta["diligencia"]["centimos"] / 100, 2, ".", ""),
        "dibujo" => "La Diligencia hanburgesa: tipula-eraztunak, barbakoa saltsa eta okela",
    ],
    [
        "slug" => "fiebre",
        "numero" => "04",
        "etiqueta" => null,
        "nombre" => "Fiebre del Oro",
        "descripcion" => "Aurkitu berri den urre-pikor bat bezain distiratsua: cheddar urtua, gorringo urrekarako arrautza eta ezti-ziape ukitu bat.",
        "ingredientes" => ["Behia 180 g", "Cheddar bikoitza", "Arrautza frijitua", "Eztia eta ziapea", "Pepinilloak", "Patata-ogia"],
        "precio" => $euros($carta["fiebre"]["centimos"]),
        "valor" => number_format($carta["fiebre"]["centimos"] / 100, 2, ".", ""),
        "dibujo" => "Fiebre del Oro hanburgesa: arrautza, cheddar gazta, okela eta ezti-ziape saltsa",
    ],
    [
        "slug" => "coyote",
        "numero" => "05",
        "etiqueta" => "Begetarianoa",
        "nombre" => "Coyote Verde",
        "descripcion" => "Basamortuan aske dabilena. Begetala eta basatia: txingarretan erretako portobelloa, guacamolea eta lima.",
        "ingredientes" => ["Txingarretako portobelloa", "Guacamolea", "Tomatea", "Kimu berdeak", "Lima-alioli", "Ogi integrala"],
        "precio" => $euros($carta["coyote"]["centimos"]),
        "valor" => number_format($carta["coyote"]["centimos"] / 100, 2, ".", ""),
        "dibujo" => "Coyote Verde hanburgesa begetarianoa: kimu berdeak, guacamolea, portobelloa eta tomatea",
    ],
];
?>
<!doctype html>
<html lang="eu">
    <head>
        <?php require app_path("includes/gtm.php"); ?>
        <meta charset="UTF-8" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/eu/gure-hanburgesak")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/nuestras-hamburguesas")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/gure-hanburgesak")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/nuestras-hamburguesas")) ?>" />
        <title>Gure txingarretako hanburgesak | El Forajidoren karta</title>
        <meta
            name="description"
            content="Arte-egurrezko parrillan egindako bost hanburgesa, El Forajido klasikotik Coyote Verde begetarianora. Denak patata rustikoekin eta aukerako saltsa batekin."
        />
        <meta name="robots" content="index, follow" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="El Forajido Burger Wagon" />
        <meta property="og:title" content="Gure txingarretako hanburgesak | El Forajidoren karta" />
        <meta
            property="og:description"
            content="Arte-egurrezko parrillan egindako bost hanburgesa, El Forajido klasikotik Coyote Verde begetarianora. Denak patata rustikoekin eta aukerako saltsa batekin."
        />
        <meta property="og:url" content="<?= e(app_url("/eu/gure-hanburgesak")) ?>" />
        <meta property="og:image" content="<?= e(app_url("assets/img/views/matrix-5.webp")) ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="Gure txingarretako hanburgesak | El Forajidoren karta" />
        <meta
            name="twitter:description"
            content="Arte-egurrezko parrillan egindako bost hanburgesa, El Forajido klasikotik Coyote Verde begetarianora. Denak patata rustikoekin eta aukerako saltsa batekin."
        />
        <meta name="twitter:image" content="<?= e(app_url("assets/img/views/matrix-5.webp")) ?>" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav02.php"); ?>

        <header class="header01-bis header01-bis--centrado">
            <div class="header01-bis__inner">
                <div class="header01-bis__content">
                    <p class="h2Especial-bis">
                        <span class="h2Especial-bis__raya" aria-hidden="true"></span>
                        <span aria-hidden="true">★</span> Karta <span aria-hidden="true">★</span>
                        <span class="h2Especial-bis__raya" aria-hidden="true"></span>
                    </p>
                    <h1 class="header01-bis__titulo">Gure hanburgesak</h1>
                    <p class="header01-bis__text">
                        Bost legez kanpoko parrillan. Denak patata rustikoekin eta aukerako saltsa batekin zerbitzatzen dira.
                    </p>
                </div>
            </div>
        </header>

        <main>
            <section class="sect02-bis" aria-labelledby="servicios-carta-eu">
                <div class="sect02-bis__contenido">
                    <h2 id="servicios-carta-eu" class="sect02-bis__titulo sect02-bis__titulo--oculto">Kartako hanburgesak</h2>

                    <div class="sect02-bis__mosaico">
                        <?php foreach ($hamburguesas as $hamburguesa): ?>
                            <?php $tituloId = "servicios-burger-" . $hamburguesa["slug"] . "-eu"; ?>
                            <article class="artProducto01" aria-labelledby="<?= e($tituloId) ?>">
                                <div class="artProducto01__cabecera artProducto01__cabecera--foto">
                                    <p class="artProducto01__numero">Nº <?= e($hamburguesa["numero"]) ?></p>
                                    <?php if ($hamburguesa["etiqueta"] !== null): ?>
                                        <p class="artProducto01__etiqueta"><?= e($hamburguesa["etiqueta"]) ?></p>
                                    <?php endif; ?>
                                    <div class="artProducto01__imagen">
                                        <img
                                            class="artProducto01__foto"
                                            src="<?= asset("assets/img/views/burgers/" . $hamburguesa["slug"] . ".webp") ?>"
                                            alt="<?= e($hamburguesa["dibujo"]) ?>"
                                            width="500"
                                            height="375"
                                            loading="lazy"
                                            decoding="async"
                                        />
                                    </div>
                                </div>
                                <div class="artProducto01__cuerpo">
                                    <h3 id="<?= e($tituloId) ?>" class="artProducto01__titulo"><?= e($hamburguesa["nombre"]) ?></h3>
                                    <p class="artProducto01__descripcion"><?= e($hamburguesa["descripcion"]) ?></p>
                                    <h4 class="artProducto01__subtitulo">Osagaiak</h4>
                                    <ul class="artProducto01__ingredientes">
                                        <?php foreach ($hamburguesa["ingredientes"] as $ingrediente): ?>
                                            <li><?= e($ingrediente) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <div class="artProducto01__pie">
                                        <div class="artProducto01__resumen">
                                            <div class="artProducto01__fianza">
                                                <p class="artProducto01__fianzaTitulo">— Fidantza —</p>
                                                <p class="artProducto01__fianzaTexto">Atera ezazu kartzelatik foodtruckean</p>
                                            </div>
                                            <p class="artProducto01__precio">
                                                <data value="<?= e($hamburguesa["valor"]) ?>"><?= e($hamburguesa["precio"]) ?></data>
                                            </p>
                                        </div>
                                        <!-- moduloCarrito01: "Añadir" y, ya en el carrito, el selector − cantidad +. -->
                                        <div
                                            class="artProducto01__compra"
                                            data-carrito-producto
                                            data-carrito-id="<?= e($hamburguesa["slug"]) ?>"
                                            data-carrito-nombre="<?= e($hamburguesa["nombre"]) ?>"
                                            data-carrito-precio="<?= e($hamburguesa["valor"]) ?>"
                                        >
                                            <button
                                                class="artProducto01__boton"
                                                type="button"
                                                data-carrito-anadir
                                                aria-label="<?= e(sprintf("Hanburgesa eskatu: %s", $hamburguesa["nombre"])) ?>"
                                            >
                                                Hanburgesa eskatu <span aria-hidden="true">★</span>
                                            </button>
                                            <div
                                                class="artProducto01__cantidad"
                                                role="group"
                                                aria-label="<?= e(sprintf("%s saskian: kopurua", $hamburguesa["nombre"])) ?>"
                                                data-carrito-selector
                                                hidden
                                            >
                                                <button
                                                    class="artProducto01__control"
                                                    type="button"
                                                    data-carrito-menos
                                                    aria-label="<?= e(sprintf("Kendu %s bat", $hamburguesa["nombre"])) ?>"
                                                >
                                                    −
                                                </button>
                                                <output class="artProducto01__unidades" data-carrito-unidades aria-live="polite">0</output>
                                                <button
                                                    class="artProducto01__control"
                                                    type="button"
                                                    data-carrito-mas
                                                    aria-label="<?= e(sprintf("Gehitu beste %s bat", $hamburguesa["nombre"])) ?>"
                                                >
                                                    +
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Separador entre pedir la hamburguesa sola o en menú. -->
                                        <p class="artProducto01__separador" aria-hidden="true">edo</p>

                                        <!-- Menú: _artProducto01.js despliega las opciones; cada una es otro producto del carrito. -->
                                        <?php $menuId = "servicios-menu-" . $hamburguesa["slug"] . "-eu"; ?>
                                        <div class="artProducto01__menu">
                                            <button
                                                class="artProducto01__menuBoton"
                                                type="button"
                                                aria-expanded="false"
                                                aria-controls="<?= e($menuId) ?>"
                                                aria-label="<?= e(sprintf("%s menua eskatu: patatak eta edaria %s gehiago", $hamburguesa["nombre"], $euros($menu["suplemento"]))) ?>"
                                                data-artproducto01-menu
                                            >
                                                Menua eskatu <span class="artProducto01__menuSuplemento">+<?= e($euros($menu["suplemento"])) ?></span>
                                            </button>
                                            <div class="artProducto01__menuOpciones" id="<?= e($menuId) ?>" hidden>
                                                <p class="artProducto01__menuTexto"><?= e(sprintf("%s patatekin eta edariarekin. Aukeratu edaria:", $hamburguesa["nombre"])) ?></p>
                                                <?php foreach ($menu["opciones"] as $idOpcion => $opcion): ?>
                                                    <?php
                                                    $centimosMenu = $carta[$hamburguesa["slug"]]["centimos"] + $menu["suplemento"];
                                                    $nombreMenu = sprintf($menu["nombre"]["eu"], $hamburguesa["nombre"], $opcion["eu"]);
                                                    ?>
                                                    <div
                                                        class="artProducto01__compra artProducto01__compra--opcion"
                                                        data-carrito-producto
                                                        data-carrito-id="<?= e($hamburguesa["slug"] . "--menu-" . $idOpcion) ?>"
                                                        data-carrito-nombre="<?= e($nombreMenu) ?>"
                                                        data-carrito-precio="<?= e($valor($centimosMenu)) ?>"
                                                    >
                                                        <p class="artProducto01__opcion">
                                                            <span class="artProducto01__opcionNombre"><?= e(ucfirst($opcion["eu"])) ?></span>
                                                            <data class="artProducto01__opcionPrecio" value="<?= e($valor($centimosMenu)) ?>"><?= e($euros($centimosMenu)) ?></data>
                                                        </p>
                                                        <button
                                                            class="artProducto01__boton artProducto01__boton--opcion"
                                                            type="button"
                                                            data-carrito-anadir
                                                            aria-label="<?= e(sprintf("Gehitu %s saskira", $nombreMenu)) ?>"
                                                        >
                                                            Gehitu
                                                        </button>
                                                        <div
                                                            class="artProducto01__cantidad artProducto01__cantidad--opcion"
                                                            role="group"
                                                            aria-label="<?= e(sprintf("%s saskian: kopurua", $nombreMenu)) ?>"
                                                            data-carrito-selector
                                                            hidden
                                                        >
                                                            <button
                                                                class="artProducto01__control"
                                                                type="button"
                                                                data-carrito-menos
                                                                aria-label="<?= e(sprintf("Kendu %s bat", $nombreMenu)) ?>"
                                                            >
                                                                −
                                                            </button>
                                                            <output class="artProducto01__unidades" data-carrito-unidades aria-live="polite">0</output>
                                                            <button
                                                                class="artProducto01__control"
                                                                type="button"
                                                                data-carrito-mas
                                                                aria-label="<?= e(sprintf("Gehitu beste %s bat", $nombreMenu)) ?>"
                                                            >
                                                                +
                                                            </button>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="sect02-bis sect02-bis--rojo sect02-bis--sesgoArriba" aria-labelledby="servicios-alergenos-eu">
                <div class="sect02-bis__contenido">
                    <div class="sect02-bis__cabecera sect02-bis__cabecera--centrado">
                        <h2 id="servicios-alergenos-eu" class="sect02-bis__titulo sect02-bis__titulo--menor">Alergenoak edo zalantzak? Galdetu sukaldariari</h2>
                        <p class="sect02-bis__texto">Glutenik gabeko ogia eskuragarri burger guztietarako (+1 €)</p>
                        <a
                            class="moduloBoton03 moduloBoton03--oscuro"
                            href="<?= asset("assets/docs/alergenos-eu.pdf") ?>"
                            type="application/pdf"
                            target="_blank"
                            rel="noopener"
                            title="Gure hanburgesen alergenoen taula PDFan (fitxa berri batean irekitzen da)"
                            >Alergenoen taula (PDF)</a
                        >
                        <?php if (!$alergenos["confirmado"]): ?>
                            <p class="sect02-bis__texto">Behin-behineko taula, sukaldeak baieztatzeko zain. Alergiaren bat baduzu, galdetu beti sukaldariari.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </main>

        <?php require app_path("includes/eu/footer02.php"); ?>
        <?php require app_path("includes/eu/carrito.php"); ?>
    </body>
</html>
