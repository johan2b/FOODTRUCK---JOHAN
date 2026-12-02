// Genera la tabla de alérgenos en PDF (es/eu) a partir de App/config/alergenos.php
// y los nombres de App/config/carta.php: npm run alergenos.
// Salida: public/assets/docs/alergenos-es.pdf y alergenos-eu.pdf (se copian a
// dist/ con el build). Usa Chrome/Chromium en modo headless: si no está en una
// ruta habitual, indicarla con la variable CHROME_PATH.
import { execFileSync } from "node:child_process";
import { existsSync, mkdirSync, mkdtempSync, rmSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { pathToFileURL } from "node:url";

const raiz = process.cwd();
const salida = join(raiz, "public", "assets", "docs");
const fuentes = join(raiz, "src", "assets", "fonts");

// El código PHP va por la entrada estándar: sin shell, las comillas no se alteran.
const datos = JSON.parse(
    execFileSync("php", [], {
        cwd: raiz,
        encoding: "utf8",
        input: '<?php echo json_encode(["alergenos" => require "App/config/alergenos.php", "carta" => require "App/config/carta.php"]);',
    }),
);
const { alergenos: tabla, carta } = datos;

const textos = {
    es: {
        titulo: "Tabla de alérgenos",
        subtitulo: "Nuestras hamburguesas · 14 alérgenos de declaración obligatoria (Reglamento UE 1169/2011)",
        hamburguesa: "Hamburguesa",
        contiene: "Contiene",
        confirmar: "Puede contener · pendiente de confirmar",
        borradorTitulo: "Borrador provisional",
        borradorTexto:
            "Información deducida de los ingredientes de la carta y pendiente de validar por cocina. Si tienes alguna alergia o intolerancia, consulta siempre al cocinero antes de pedir.",
        nota: "Pan sin gluten disponible para todas las burgers (+1 €). Pregunta al cocinero por las trazas y por cualquier duda.",
        revision: "Revisión",
        marca: "Borrador",
    },
    eu: {
        titulo: "Alergenoen taula",
        subtitulo: "Gure hanburgesak · Derrigorrez adierazi beharreko 14 alergenoak (EBko 1169/2011 Erregelamendua)",
        hamburguesa: "Hanburgesa",
        contiene: "Badu",
        confirmar: "Izan dezake · berresteko zain",
        borradorTitulo: "Behin-behineko zirriborroa",
        borradorTexto:
            "Kartako osagaietatik ondorioztatutako informazioa, sukaldeak baieztatzeko zain. Alergiaren edo intolerantziaren bat baduzu, galdetu beti sukaldariari eskatu aurretik.",
        nota: "Glutenik gabeko ogia eskuragarri burger guztietarako (+1 €). Galdetu sukaldariari aztarnei buruz eta edozein zalantzarako.",
        revision: "Berrikuspena",
        marca: "Zirriborroa",
    },
};

const escapar = (texto) =>
    String(texto).replace(/[&<>"]/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" })[c]);

const fuente = (archivo) => pathToFileURL(join(fuentes, archivo)).href;

function html(idioma) {
    const t = textos[idioma];
    const claves = Object.keys(tabla.alergenos);
    const borrador = !tabla.confirmado;

    const cabeceras = claves.map((clave) => `<th scope="col"><span>${escapar(tabla.alergenos[clave][idioma])}</span></th>`).join("");
    const filas = Object.entries(tabla.platos)
        .map(([id, plato]) => {
            const celdas = claves
                .map((clave) => {
                    if (plato.contiene.includes(clave)) {
                        return `<td><span class="marca marca--si" title="${escapar(t.contiene)}">●</span></td>`;
                    }
                    if (plato.confirmar.includes(clave)) {
                        return `<td><span class="marca marca--duda" title="${escapar(t.confirmar)}">?</span></td>`;
                    }
                    return "<td></td>";
                })
                .join("");
            return `<tr><th scope="row">${escapar(carta[id]?.nombre ?? id)}</th>${celdas}</tr>`;
        })
        .join("");

    return `<!doctype html>
<html lang="${idioma}">
<head>
<meta charset="utf-8" />
<title>${escapar(t.titulo)} · El Forajido</title>
<style>
    @font-face { font-family: "Ultra"; src: url("${fuente("Ultra-Regular.woff2")}") format("woff2"); }
    @font-face { font-family: "Playfair Display"; font-style: italic; src: url("${fuente("PlayfairDisplay-Italic.woff2")}") format("woff2"); }
    @font-face { font-family: "Montserrat"; src: url("${fuente("Montserrat-Regular.ttf")}"); }
    @font-face { font-family: "League Spartan"; font-weight: 100 900; src: url("${fuente("LeagueSpartan-VariableFont_wght.ttf")}"); }
    @page { size: A4 landscape; margin: 0; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    /* Página fija: nada puede desbordarla (Chrome encogería todo para que quepa). */
    html, body { width: 297mm; height: 210mm; overflow: hidden; }
    body {
        position: relative;
        display: flex;
        flex-direction: column;
        background: #f1e4c8;
        color: #1a1210;
        font-family: "Montserrat", Arial, sans-serif;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .cabecera {
        padding: 9mm 14mm 7mm;
        background: #140f0d;
        border-bottom: 2mm solid #b5241c;
        color: #f1e4c8;
    }
    .marcaNombre {
        font-family: "League Spartan", sans-serif;
        font-weight: 800;
        font-size: 11pt;
        letter-spacing: 0.18em;
        color: #b5241c;
        text-transform: uppercase;
    }
    h1 {
        margin-top: 2mm;
        font-family: "Ultra", Georgia, serif;
        font-weight: 400;
        font-size: 26pt;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }
    .subtitulo { margin-top: 1.5mm; font-size: 9.5pt; color: #b3a58c; }
    main { flex: 1; padding: 7mm 14mm 0; }
    .aviso {
        margin-bottom: 5mm;
        padding: 3mm 4mm;
        border: 0.6mm solid #b5241c;
        background: rgba(181, 36, 28, 0.08);
        font-size: 9pt;
        line-height: 1.4;
    }
    .aviso strong { color: #b5241c; text-transform: uppercase; letter-spacing: 0.08em; }
    table { width: 100%; border-collapse: collapse; table-layout: fixed; }
    thead th {
        height: 34mm;
        padding: 0 0 2mm;
        border-bottom: 0.6mm solid #1a1210;
        vertical-align: bottom;
        font-size: 9.5pt;
        font-weight: 700;
    }
    thead th span { display: inline-block; writing-mode: vertical-rl; rotate: 180deg; white-space: nowrap; }
    thead th:first-child { width: 54mm; text-align: left; font-family: "Ultra", Georgia, serif; font-weight: 400; font-size: 10pt; text-transform: uppercase; }
    tbody th {
        padding: 4.6mm 2mm 4.6mm 0;
        text-align: left;
        font-family: "Ultra", Georgia, serif;
        font-weight: 400;
        font-size: 12pt;
        text-transform: uppercase;
        white-space: nowrap;
    }
    tbody tr { border-bottom: 0.3mm dashed #5a4a3c; }
    tbody tr:nth-child(odd) { background: rgba(90, 74, 60, 0.07); }
    td { text-align: center; vertical-align: middle; border-left: 0.2mm solid rgba(90, 74, 60, 0.25); }
    .marca {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 7.5mm;
        height: 7.5mm;
        border-radius: 50%;
        font-size: 9pt;
        font-weight: 700;
        line-height: 1;
    }
    .marca--si { background: #b5241c; color: #b5241c; font-size: 0; }
    .marca--duda { border: 0.5mm dashed #5a4a3c; color: #5a4a3c; }
    .leyenda { display: flex; gap: 8mm; margin-top: 5mm; font-size: 10pt; align-items: center; }
    .leyenda span { display: inline-flex; align-items: center; gap: 2mm; }
    .leyenda .marca { width: 5mm; height: 5mm; font-size: 7.5pt; }
    .pie {
        display: flex;
        justify-content: space-between;
        gap: 8mm;
        padding: 4mm 14mm 6mm;
        font-family: "Playfair Display", Georgia, serif;
        font-style: italic;
        font-size: 9.5pt;
        color: #5a4a3c;
    }
    .marcaAgua {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        font-family: "Ultra", Georgia, serif;
        font-size: 110pt;
        text-transform: uppercase;
        color: rgba(181, 36, 28, 0.1);
        rotate: -18deg;
    }
</style>
</head>
<body>
    ${borrador ? `<div class="marcaAgua" aria-hidden="true">${escapar(t.marca)}</div>` : ""}
    <header class="cabecera">
        <p class="marcaNombre">El Forajido · Burger Wagon</p>
        <h1>${escapar(t.titulo)}</h1>
        <p class="subtitulo">${escapar(t.subtitulo)}</p>
    </header>
    <main>
        ${borrador ? `<p class="aviso"><strong>${escapar(t.borradorTitulo)}.</strong> ${escapar(t.borradorTexto)}</p>` : ""}
        <table>
            <thead><tr><th scope="col">${escapar(t.hamburguesa)}</th>${cabeceras}</tr></thead>
            <tbody>${filas}</tbody>
        </table>
        <p class="leyenda">
            <span><span class="marca marca--si">●</span>${escapar(t.contiene)}</span>
            <span><span class="marca marca--duda">?</span>${escapar(t.confirmar)}</span>
        </p>
    </main>
    <footer class="pie">
        <p>${escapar(t.nota)}</p>
        <p>${escapar(t.revision)}: ${escapar(tabla.revision)}</p>
    </footer>
</body>
</html>`;
}

function buscarChrome() {
    const candidatos = [
        process.env.CHROME_PATH,
        "C:/Program Files/Google/Chrome/Application/chrome.exe",
        "C:/Program Files (x86)/Google/Chrome/Application/chrome.exe",
        "C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe",
        "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome",
        "/usr/bin/google-chrome",
        "/usr/bin/chromium",
        "/usr/bin/chromium-browser",
    ].filter(Boolean);
    const ruta = candidatos.find((c) => existsSync(c));

    if (!ruta) {
        console.error("No se encuentra Chrome/Chromium. Indica su ruta con la variable CHROME_PATH.");
        process.exit(1);
    }
    return ruta;
}

const chrome = buscarChrome();
const temporal = mkdtempSync(join(tmpdir(), "alergenos-"));
mkdirSync(salida, { recursive: true });

for (const idioma of Object.keys(textos)) {
    const pagina = join(temporal, `alergenos-${idioma}.html`);
    const pdf = join(salida, `alergenos-${idioma}.pdf`);
    writeFileSync(pagina, html(idioma));
    execFileSync(chrome, [
        "--headless=new",
        "--disable-gpu",
        "--no-pdf-header-footer",
        `--user-data-dir=${join(temporal, "perfil")}`,
        `--print-to-pdf=${pdf}`,
        pathToFileURL(pagina).href,
    ], { stdio: "ignore" });
    console.log(`PDF generado: ${pdf}`);
}

rmSync(temporal, { recursive: true, force: true });

if (!tabla.confirmado) {
    console.warn("Aviso: alergenos.php no está confirmado; los PDF llevan la marca de borrador.");
}
