// moduloDisparo01: disparos sobre un objetivo (p. ej. artCartel01). Cada clic
// abre un agujero de bala en el objetivo y deja la marca del impacto en la
// "pared" que hay detrás (la raíz .moduloDisparo01, p. ej. header01-bis).
//
// Marcado:
// - Raíz: .moduloDisparo01 (la pared). data-disparo01-auto="3000" dispara solo
//   una vez a los N ms si todavía no se ha disparado.
// - Objetivo: .moduloDisparo01__objetivo dentro de la raíz.
// - Soporte: .moduloDisparo01__soporte, contenedor del objetivo. Lleva la sombra
//   (drop-shadow), porque la máscara del objetivo recortaría su box-shadow.
// - data-disparo01-etiqueta en la raíz: nombre accesible del botón de disparo.
// - data-disparo01-sonido en la raíz (opcional): URL de una grabación del
//   disparo. Sin ella, el sonido se sintetiza con Web Audio (revólver Colt
//   Single Action Army de pólvora negra y el clic del martillo al amartillar).
//
// El JS crea tres <canvas>: las marcas de la pared (detrás de todo el contenido
// de la raíz), el lienzo del objetivo (bordes quemados y grietas del papel),
// que además recibe los clics y el teclado, y el humo (encima de todo, sin
// recibir clics): fogonazo y estela de humo que sale del punto del cursor,
// como si el disparo viniera de él. El agujero se recorta con una máscara CSS
// generada en otro canvas. Los disparos son ilimitados.
//
// Solo suenan los disparos del usuario (clic o teclado): el automático no,
// porque el navegador bloquea el audio antes de la primera interacción.

const RADIO_MIN = 9;
const RADIO_MAX = 13;

// --- Sonido --------------------------------------------------------------
// Un único AudioContext para toda la página, creado en el primer disparo
// (los navegadores solo lo permiten tras un gesto del usuario).
let audio = null;
let ruido = null;
const grabaciones = new Map();

function contextoAudio() {
    const Contexto = window.AudioContext || window.webkitAudioContext;
    if (!Contexto) {
        return null;
    }
    if (!audio) {
        audio = new Contexto();
        // Dos segundos de ruido blanco: la materia prima de la detonación.
        ruido = audio.createBuffer(1, audio.sampleRate * 2, audio.sampleRate);
        const datos = ruido.getChannelData(0);
        for (let i = 0; i < datos.length; i++) {
            datos[i] = Math.random() * 2 - 1;
        }
    }
    if (audio.state === "suspended") {
        audio.resume();
    }
    return audio;
}

// Ráfaga de ruido filtrado con envolvente de ataque instantáneo y caída
// exponencial. Devuelve el nodo final para conectarlo donde convenga.
function rafaga(ctx, destino, { inicio, filtro, frecuencia, q = 1, volumen, caida, ataque = 0.001 }) {
    const fuente = ctx.createBufferSource();
    fuente.buffer = ruido;
    // Cada ráfaga empieza en un punto distinto del ruido: ningún disparo suena igual.
    const desfase = Math.random() * (ruido.duration - caida - 0.1);
    const filtroNodo = ctx.createBiquadFilter();
    filtroNodo.type = filtro;
    filtroNodo.frequency.value = frecuencia;
    filtroNodo.Q.value = q;
    const ganancia = ctx.createGain();
    ganancia.gain.setValueAtTime(0.0001, inicio);
    ganancia.gain.exponentialRampToValueAtTime(volumen, inicio + ataque);
    ganancia.gain.exponentialRampToValueAtTime(0.0001, inicio + ataque + caida);
    fuente.connect(filtroNodo).connect(ganancia).connect(destino);
    fuente.start(inicio, desfase, ataque + caida + 0.05);
}

// Colt Single Action Army (.45 Colt, pólvora negra): chasquido supersónico
// muy corto, estampido grave y redondo, cola larga con eco de exterior y,
// al final, el doble clic del martillo al amartillar para el siguiente tiro.
function sintetizarColt(ctx) {
    const t = ctx.currentTime + 0.005;
    const variacion = 0.9 + Math.random() * 0.2;

    const compresor = ctx.createDynamicsCompressor();
    compresor.threshold.value = -10;
    compresor.ratio.value = 6;
    const salida = ctx.createGain();
    salida.gain.value = 0.85;
    compresor.connect(salida).connect(ctx.destination);

    // Eco: una repetición apagada y lejana de lo que entra en él.
    const eco = ctx.createDelay(1);
    eco.delayTime.value = 0.16 + Math.random() * 0.06;
    const ecoFiltro = ctx.createBiquadFilter();
    ecoFiltro.type = "lowpass";
    ecoFiltro.frequency.value = 1200;
    const ecoRetorno = ctx.createGain();
    ecoRetorno.gain.value = 0.28;
    eco.connect(ecoFiltro).connect(ecoRetorno).connect(compresor);
    ecoRetorno.connect(eco);

    // 1. Chasquido: agudo y seco.
    rafaga(ctx, compresor, { inicio: t, filtro: "highpass", frecuencia: 2200 * variacion, volumen: 1, caida: 0.045 });
    // 2. Cuerpo de la detonación: ruido grave con algo más de duración.
    rafaga(ctx, compresor, { inicio: t, filtro: "lowpass", frecuencia: 950 * variacion, volumen: 0.95, caida: 0.32 });
    rafaga(ctx, eco, { inicio: t, filtro: "lowpass", frecuencia: 700, volumen: 0.6, caida: 0.25 });

    // 3. Golpe de presión: tono grave que cae rápido (el "bum" de la pólvora negra).
    const golpe = ctx.createOscillator();
    golpe.type = "sine";
    golpe.frequency.setValueAtTime(120 * variacion, t);
    golpe.frequency.exponentialRampToValueAtTime(38, t + 0.18);
    const golpeGanancia = ctx.createGain();
    golpeGanancia.gain.setValueAtTime(0.0001, t);
    golpeGanancia.gain.exponentialRampToValueAtTime(0.9, t + 0.004);
    golpeGanancia.gain.exponentialRampToValueAtTime(0.0001, t + 0.35);
    golpe.connect(golpeGanancia).connect(compresor);
    golpe.start(t);
    golpe.stop(t + 0.4);

    // 4. Cola: retumbo del entorno que se apaga despacio.
    rafaga(ctx, compresor, { inicio: t + 0.01, filtro: "bandpass", frecuencia: 380, q: 0.6, volumen: 0.22, caida: 1.1, ataque: 0.03 });

    // 5. Martillo amartillado: dos clics metálicos (acción simple).
    const martillo = t + 0.55 + Math.random() * 0.1;
    rafaga(ctx, compresor, { inicio: martillo, filtro: "bandpass", frecuencia: 3200, q: 4, volumen: 0.18, caida: 0.025 });
    rafaga(ctx, compresor, { inicio: martillo + 0.07, filtro: "bandpass", frecuencia: 2600, q: 5, volumen: 0.22, caida: 0.03 });
}

// Grabación propia (data-disparo01-sonido): se descarga y decodifica una vez.
// Si falla, se usa el sonido sintetizado.
function sonarGrabacion(ctx, url) {
    if (!grabaciones.has(url)) {
        grabaciones.set(
            url,
            fetch(url)
                .then((respuesta) => respuesta.arrayBuffer())
                .then((datos) => ctx.decodeAudioData(datos))
                .catch(() => null),
        );
    }
    grabaciones.get(url).then((buffer) => {
        if (!buffer) {
            sintetizarColt(ctx);
            return;
        }
        const fuente = ctx.createBufferSource();
        fuente.buffer = buffer;
        fuente.connect(ctx.destination);
        fuente.start();
    });
}

function sonarDisparo(url) {
    const ctx = contextoAudio();
    if (!ctx) {
        return;
    }
    url ? sonarGrabacion(ctx, url) : sintetizarColt(ctx);
}

// --- Humo ----------------------------------------------------------------
// Bocanadas de humo (círculos con degradado) que salen del punto del disparo:
// una primera ráfaga rápida hacia fuera (los gases del cañón) y otras más
// lentas que suben ondulando, como el humo que queda saliendo del revólver.
function crearBocanadas(x, y) {
    const ahora = performance.now();
    const bocanadas = [];
    // Ráfaga inicial: sale en todas direcciones y frena enseguida.
    for (let i = 0; i < 12; i++) {
        const angulo = Math.random() * Math.PI * 2;
        const velocidad = 0.35 + Math.random() * 0.45;
        bocanadas.push({
            x,
            y,
            vx: Math.cos(angulo) * velocidad,
            vy: Math.sin(angulo) * velocidad - 0.05,
            radio: 8 + Math.random() * 6,
            crece: 0.045 + Math.random() * 0.035,
            opacidad: 0.6 + Math.random() * 0.2,
            nace: ahora,
            vida: 1100 + Math.random() * 600,
            fase: Math.random() * Math.PI * 2,
        });
    }
    // Estela: nace durante unos 0,7 s y sube despacio.
    for (let i = 0; i < 18; i++) {
        bocanadas.push({
            x: x + (Math.random() - 0.5) * 4,
            y: y + (Math.random() - 0.5) * 4,
            vx: (Math.random() - 0.5) * 0.04,
            vy: -0.05 - Math.random() * 0.05,
            radio: 6 + Math.random() * 4,
            crece: 0.022 + Math.random() * 0.02,
            opacidad: 0.45 + Math.random() * 0.2,
            nace: ahora + i * 40,
            vida: 2000 + Math.random() * 1000,
            fase: Math.random() * Math.PI * 2,
        });
    }
    return bocanadas;
}

// Fogonazo: destello naranja muy breve en el punto del disparo.
function pintarFogonazo(ctx, f, ahora) {
    const progreso = (ahora - f.nace) / 90;
    if (progreso >= 1) {
        return false;
    }
    const radio = 10 + progreso * 22;
    const degradado = ctx.createRadialGradient(f.x, f.y, 0, f.x, f.y, radio);
    degradado.addColorStop(0, `rgba(255, 244, 200, ${0.95 * (1 - progreso)})`);
    degradado.addColorStop(0.35, `rgba(255, 170, 60, ${0.7 * (1 - progreso)})`);
    degradado.addColorStop(1, "rgba(200, 60, 20, 0)");
    ctx.fillStyle = degradado;
    ctx.beginPath();
    ctx.arc(f.x, f.y, radio, 0, Math.PI * 2);
    ctx.fill();
    return true;
}

// Avanza y pinta una bocanada; devuelve false cuando ya se ha disipado.
function pintarBocanada(ctx, b, ahora, paso) {
    if (ahora < b.nace) {
        return true;
    }
    const edad = ahora - b.nace;
    if (edad >= b.vida) {
        return false;
    }
    // Rozamiento del aire, flotación hacia arriba y un leve vaivén.
    b.vx *= Math.pow(0.985, paso);
    b.vy = b.vy * Math.pow(0.985, paso) - 0.0009 * paso;
    b.x += (b.vx + Math.sin(b.fase + edad / 260) * 0.03) * paso;
    b.y += b.vy * paso;
    b.radio += b.crece * paso;

    const progreso = edad / b.vida;
    // Aparece rápido y se desvanece despacio.
    const alfa = b.opacidad * Math.min(1, progreso * 8) * Math.pow(1 - progreso, 1.6);
    const degradado = ctx.createRadialGradient(b.x, b.y, 0, b.x, b.y, b.radio);
    // Gris medio: se distingue sobre el fondo oscuro y sobre el papel crema.
    degradado.addColorStop(0, `rgba(196, 188, 176, ${alfa})`);
    degradado.addColorStop(0.55, `rgba(140, 132, 122, ${alfa * 0.6})`);
    degradado.addColorStop(1, "rgba(110, 102, 94, 0)");
    ctx.fillStyle = degradado;
    ctx.beginPath();
    ctx.arc(b.x, b.y, b.radio, 0, Math.PI * 2);
    ctx.fill();
    return true;
}

// Generador pseudoaleatorio con semilla: cada agujero se redibuja igual.
function azar(semilla) {
    let s = semilla >>> 0;
    return () => {
        s = (s + 0x6d2b79f5) >>> 0;
        let t = s;
        t = Math.imul(t ^ (t >>> 15), t | 1);
        t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
        return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
}

// Contorno irregular de un agujero (papel desgarrado).
function trazarAgujero(ctx, x, y, r, rnd) {
    const puntos = 16 + Math.floor(rnd() * 6);
    ctx.beginPath();
    for (let i = 0; i < puntos; i++) {
        const angulo = (i / puntos) * Math.PI * 2;
        const radio = r * (0.72 + rnd() * 0.5);
        const px = x + Math.cos(angulo) * radio;
        const py = y + Math.sin(angulo) * radio;
        i === 0 ? ctx.moveTo(px, py) : ctx.lineTo(px, py);
    }
    ctx.closePath();
}

// Recorte del agujero en la máscara (y alguna astilla de papel alrededor).
function recortar(ctx, d) {
    const rnd = azar(d.semilla);
    ctx.globalCompositeOperation = "destination-out";
    ctx.fillStyle = "#000";
    trazarAgujero(ctx, d.x, d.y, d.r, rnd);
    ctx.fill();
    // Desgarro mayor en algunos disparos: el cartel acaba hecho trizas.
    if (d.desgarro) {
        const angulo = rnd() * Math.PI * 2;
        trazarAgujero(ctx, d.x + Math.cos(angulo) * d.r * 0.9, d.y + Math.sin(angulo) * d.r * 0.9, d.r * 1.25, rnd);
        ctx.fill();
    }
    const astillas = 2 + Math.floor(rnd() * 3);
    for (let i = 0; i < astillas; i++) {
        const angulo = rnd() * Math.PI * 2;
        const dist = d.r * (0.9 + rnd() * 0.5);
        const ax = d.x + Math.cos(angulo) * dist;
        const ay = d.y + Math.sin(angulo) * dist;
        const tam = 1.5 + rnd() * 2.5;
        ctx.beginPath();
        ctx.moveTo(ax, ay);
        ctx.lineTo(ax + Math.cos(angulo + 1.3) * tam, ay + Math.sin(angulo + 1.3) * tam);
        ctx.lineTo(ax + Math.cos(angulo - 1.3) * tam, ay + Math.sin(angulo - 1.3) * tam);
        ctx.closePath();
        ctx.fill();
    }
    ctx.globalCompositeOperation = "source-over";
}

// Borde quemado y grietas del papel alrededor del agujero.
function quemar(ctx, d) {
    const rnd = azar(d.semilla + 7);
    // Anillo fino de pólvora y papel chamuscado, pegado al agujero.
    const exterior = d.r * (d.desgarro ? 2.1 : 1.7);
    const halo = ctx.createRadialGradient(d.x, d.y, d.r * 0.7, d.x, d.y, exterior);
    halo.addColorStop(0, "rgba(40, 26, 16, 0.85)");
    halo.addColorStop(0.4, "rgba(70, 50, 34, 0.45)");
    halo.addColorStop(1, "rgba(90, 70, 50, 0)");
    ctx.fillStyle = halo;
    ctx.beginPath();
    ctx.arc(d.x, d.y, exterior, 0, Math.PI * 2);
    ctx.fill();

    // Pequeños desgarros del papel hacia fuera.
    ctx.strokeStyle = "rgba(26, 18, 16, 0.6)";
    ctx.lineCap = "round";
    const desgarros = 3 + Math.floor(rnd() * 3);
    for (let i = 0; i < desgarros; i++) {
        const angulo = rnd() * Math.PI * 2;
        const desde = d.r * 0.9;
        const hasta = d.r * (1.2 + rnd() * 0.5);
        ctx.lineWidth = 0.6 + rnd() * 0.6;
        ctx.beginPath();
        ctx.moveTo(d.x + Math.cos(angulo) * desde, d.y + Math.sin(angulo) * desde);
        ctx.lineTo(d.x + Math.cos(angulo + 0.08) * hasta, d.y + Math.sin(angulo + 0.08) * hasta);
        ctx.stroke();
    }
}

// Marca del impacto en la pared: hollín, cráter y grietas.
function impactar(ctx, x, y, r, semilla) {
    const rnd = azar(semilla + 13);
    const hollin = ctx.createRadialGradient(x, y, 0, x, y, r * 3);
    hollin.addColorStop(0, "rgba(0, 0, 0, 0.85)");
    hollin.addColorStop(0.45, "rgba(0, 0, 0, 0.45)");
    hollin.addColorStop(1, "rgba(0, 0, 0, 0)");
    ctx.fillStyle = hollin;
    ctx.beginPath();
    ctx.arc(x, y, r * 3, 0, Math.PI * 2);
    ctx.fill();

    ctx.strokeStyle = "rgba(122, 96, 72, 0.45)";
    ctx.lineCap = "round";
    const grietas = 4 + Math.floor(rnd() * 4);
    for (let i = 0; i < grietas; i++) {
        let angulo = rnd() * Math.PI * 2;
        let px = x + Math.cos(angulo) * r * 0.7;
        let py = y + Math.sin(angulo) * r * 0.7;
        ctx.lineWidth = 0.5 + rnd() * 0.8;
        ctx.beginPath();
        ctx.moveTo(px, py);
        const tramos = 1 + Math.floor(rnd() * 2);
        for (let t = 0; t < tramos; t++) {
            angulo += (rnd() - 0.5) * 0.8;
            const paso = r * (0.4 + rnd() * 0.5);
            px += Math.cos(angulo) * paso;
            py += Math.sin(angulo) * paso;
            ctx.lineTo(px, py);
        }
        ctx.stroke();
    }

    // Borde del cráter, algo más claro, y el fondo casi negro.
    ctx.fillStyle = "rgba(90, 72, 58, 0.9)";
    trazarAgujero(ctx, x, y, r * 0.85, rnd);
    ctx.fill();
    ctx.fillStyle = "#050302";
    trazarAgujero(ctx, x, y, r * 0.6, rnd);
    ctx.fill();

    ctx.fillStyle = "rgba(160, 130, 100, 0.6)";
    for (let i = 0; i < 6; i++) {
        const angulo = rnd() * Math.PI * 2;
        const dist = r * (1.1 + rnd() * 1.4);
        ctx.beginPath();
        ctx.arc(x + Math.cos(angulo) * dist, y + Math.sin(angulo) * dist, 0.6 + rnd() * 1.1, 0, Math.PI * 2);
        ctx.fill();
    }
}

function prepararLienzo(canvas, ancho, alto) {
    const dpr = window.devicePixelRatio || 1;
    canvas.width = Math.max(1, Math.round(ancho * dpr));
    canvas.height = Math.max(1, Math.round(alto * dpr));
    const ctx = canvas.getContext("2d");
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.clearRect(0, 0, ancho, alto);
    return ctx;
}

function iniciar(raiz) {
    const objetivo = raiz.querySelector(".moduloDisparo01__objetivo");

    if (!objetivo || raiz.dataset.disparo01Listo) {
        return;
    }

    raiz.dataset.disparo01Listo = "true";

    const soporte = objetivo.closest(".moduloDisparo01__soporte");
    const reducido = window.matchMedia("(prefers-reduced-motion: reduce)");
    const disparos = [];

    // Pared: marcas detrás del contenido de la raíz.
    const pared = document.createElement("canvas");
    pared.className = "moduloDisparo01__marcas";
    pared.setAttribute("aria-hidden", "true");
    raiz.prepend(pared);

    // Lienzo del objetivo: bordes quemados; recibe los disparos.
    const lienzo = document.createElement("canvas");
    lienzo.className = "moduloDisparo01__lienzo";
    lienzo.tabIndex = 0;
    lienzo.setAttribute("role", "button");
    lienzo.setAttribute("aria-label", raiz.dataset.disparo01Etiqueta || "Disparar");
    objetivo.append(lienzo);

    // Humo: encima de todo y sin recibir clics.
    const humo = document.createElement("canvas");
    humo.className = "moduloDisparo01__humo";
    humo.setAttribute("aria-hidden", "true");
    raiz.append(humo);
    let ctxHumo;
    let bocanadas = [];
    let fogonazos = [];
    let animando = false;
    let ultimoFotograma = 0;

    // Bucle de animación: solo corre mientras queda humo en el aire.
    const animarHumo = (ahora) => {
        // paso: milisegundos desde el fotograma anterior (acotado tras pausas).
        const paso = Math.min(50, ahora - ultimoFotograma);
        ultimoFotograma = ahora;
        ctxHumo.clearRect(0, 0, raiz.clientWidth, raiz.clientHeight);
        bocanadas = bocanadas.filter((b) => pintarBocanada(ctxHumo, b, ahora, paso));
        fogonazos = fogonazos.filter((f) => pintarFogonazo(ctxHumo, f, ahora));
        if (bocanadas.length || fogonazos.length) {
            window.requestAnimationFrame(animarHumo);
        } else {
            animando = false;
        }
    };

    const echarHumo = (x, y) => {
        if (reducido.matches) {
            return;
        }
        fogonazos.push({ x, y, nace: performance.now() });
        bocanadas.push(...crearBocanadas(x, y));
        if (!animando) {
            animando = true;
            ultimoFotograma = performance.now();
            window.requestAnimationFrame(animarHumo);
        }
    };

    // Máscara: blanco = se ve, transparente = agujero.
    const mascara = document.createElement("canvas");
    let urlMascara = null;
    let pendienteMascara = false;

    const medidas = () => ({ ancho: objetivo.offsetWidth, alto: objetivo.offsetHeight });

    // Centro del objetivo sin transformar, relativo a la raíz (offsetLeft/Top
    // ignoran giros y balanceos): las marcas de la pared se anclan a él.
    const centroObjetivo = () => {
        let x = objetivo.offsetWidth / 2;
        let y = objetivo.offsetHeight / 2;
        let el = objetivo;
        while (el && el !== raiz) {
            x += el.offsetLeft;
            y += el.offsetTop;
            el = el.offsetParent;
        }
        return { x, y };
    };

    // Publica la máscara como imagen. La nueva se precarga y decodifica ANTES
    // de asignarla: si se asigna sin cargar, el navegador pinta el objetivo un
    // instante sin máscara válida y el cartel "parpadea" (desaparece entero).
    // Si llegan disparos mientras tanto, se vuelve a publicar al terminar.
    let otraMascara = false;
    const publicarMascara = () => {
        if (pendienteMascara) {
            otraMascara = true;
            return;
        }
        pendienteMascara = true;
        otraMascara = false;
        mascara.toBlob((blob) => {
            if (!blob) {
                pendienteMascara = false;
                return;
            }
            const nueva = URL.createObjectURL(blob);
            const imagen = new Image();
            imagen.src = nueva;
            const asignar = () => {
                const anterior = urlMascara;
                urlMascara = nueva;
                objetivo.style.setProperty("--disparo01-mascara", `url("${nueva}")`);
                objetivo.classList.add("moduloDisparo01__objetivo--tocado");
                if (anterior) {
                    // La anterior se libera cuando la nueva ya está pintada.
                    window.setTimeout(() => URL.revokeObjectURL(anterior), 1000);
                }
                pendienteMascara = false;
                if (otraMascara) {
                    publicarMascara();
                }
            };
            imagen.decode().then(asignar, asignar);
        });
    };

    // Dibuja un disparo en el objetivo (agujero + quemado) y en la pared.
    const pintarObjetivo = (ctxMascara, ctxLienzo, d, ancho, alto) => {
        const local = { ...d, x: d.u * ancho, y: d.v * alto };
        recortar(ctxMascara, local);
        quemar(ctxLienzo, local);
    };

    const pintarPared = (ctxPared, d, centro) => {
        impactar(ctxPared, centro.x + d.dx, centro.y + d.dy, d.r, d.semilla);
    };

    let ctxMascara;
    let ctxLienzo;
    let ctxPared;

    // Rehace todo al cambiar de tamaño.
    const redibujar = () => {
        const { ancho, alto } = medidas();
        ctxMascara = mascara.getContext("2d");
        mascara.width = Math.max(1, Math.round(ancho));
        mascara.height = Math.max(1, Math.round(alto));
        ctxMascara.fillStyle = "#fff";
        ctxMascara.fillRect(0, 0, mascara.width, mascara.height);
        ctxLienzo = prepararLienzo(lienzo, ancho, alto);
        ctxPared = prepararLienzo(pared, raiz.clientWidth, raiz.clientHeight);
        ctxHumo = prepararLienzo(humo, raiz.clientWidth, raiz.clientHeight);
        const centro = centroObjetivo();
        disparos.forEach((d) => {
            pintarObjetivo(ctxMascara, ctxLienzo, d, ancho, alto);
            pintarPared(ctxPared, d, centro);
        });
        if (disparos.length) {
            publicarMascara();
        }
    };

    // x, y: punto del impacto en coordenadas locales del objetivo (sin girar).
    // xPared, yPared: el mismo punto sobre la pared, relativo a la raíz.
    // conSonido: solo en los disparos del usuario (clic o teclado).
    const disparar = (x, y, xPared, yPared, conSonido = false) => {
        if (conSonido) {
            sonarDisparo(raiz.dataset.disparo01Sonido);
        }
        echarHumo(xPared, yPared);

        const { ancho, alto } = medidas();
        const centro = centroObjetivo();
        const semilla = Math.floor(Math.random() * 1e9);
        const d = {
            u: x / ancho,
            v: y / alto,
            dx: xPared - centro.x,
            dy: yPared - centro.y,
            r: RADIO_MIN + Math.random() * (RADIO_MAX - RADIO_MIN),
            desgarro: Math.random() < 0.3,
            semilla,
        };
        disparos.push(d);
        pintarObjetivo(ctxMascara, ctxLienzo, d, ancho, alto);
        pintarPared(ctxPared, d, centro);
        publicarMascara();

        if (soporte && !reducido.matches) {
            soporte.classList.remove("moduloDisparo01__soporte--golpe");
            void soporte.offsetWidth;
            soporte.classList.add("moduloDisparo01__soporte--golpe");
        }
    };

    // Punto del objetivo (local) → punto de la pared: se calcula con la
    // posición real en pantalla, que ya incluye el giro y el balanceo.
    const paredDesdePantalla = (clientX, clientY) => {
        const caja = raiz.getBoundingClientRect();
        return { x: clientX - caja.left - raiz.clientLeft, y: clientY - caja.top - raiz.clientTop };
    };

    lienzo.addEventListener("click", (evento) => {
        // offsetX/Y están en coordenadas locales del lienzo, sin el giro.
        const enPared = paredDesdePantalla(evento.clientX, evento.clientY);
        disparar(evento.offsetX, evento.offsetY, enPared.x, enPared.y, true);
    });

    // Teclado: Intro o Espacio disparan a un punto al azar del objetivo.
    const disparoAlAzar = (u = 0.12 + Math.random() * 0.76, v = 0.1 + Math.random() * 0.8, conSonido = false) => {
        const { ancho, alto } = medidas();
        // Aproximación al punto de la pared: el giro del cartel es de pocos grados.
        const centro = centroObjetivo();
        disparar(u * ancho, v * alto, centro.x + (u - 0.5) * ancho, centro.y + (v - 0.5) * alto, conSonido);
    };

    lienzo.addEventListener("keydown", (evento) => {
        if (evento.key === "Enter" || evento.key === " ") {
            evento.preventDefault();
            disparoAlAzarEnPantalla(0.12 + Math.random() * 0.76, 0.1 + Math.random() * 0.8, true);
        }
    });

    redibujar();
    // La pared y el objetivo pueden cambiar de tamaño por separado (fuentes, giro).
    const observador = new ResizeObserver(() => redibujar());
    observador.observe(raiz);
    observador.observe(objetivo);

    // Primer disparo automático (solo si nadie ha disparado todavía).
    const auto = Number(raiz.dataset.disparo01Auto);
    if (auto > 0) {
        window.setTimeout(() => {
            if (disparos.length > 0) {
                return;
            }
            const caja = lienzo.getBoundingClientRect();
            if (caja.width === 0) {
                return;
            }
            // Arriba a la derecha del cartel, con algo de variación.
            const u = 0.7 + Math.random() * 0.1;
            const v = 0.16 + Math.random() * 0.08;
            disparoAlAzarEnPantalla(u, v);
        }, auto);
    }

    // Dispara a un punto local (u, v) calculando su posición real en pantalla
    // con la matriz del objetivo, para que la marca de la pared quede detrás.
    function disparoAlAzarEnPantalla(u, v, conSonido = false) {
        const { ancho, alto } = medidas();
        const punto = localAPantalla(objetivo, u * ancho, v * alto);
        if (!punto) {
            disparoAlAzar(u, v, conSonido);
            return;
        }
        const enPared = paredDesdePantalla(punto.x, punto.y);
        disparar(u * ancho, v * alto, enPared.x, enPared.y, conSonido);
    }
}

// Convierte un punto local de un elemento (sin transformar) a coordenadas de
// pantalla usando DOMMatrix con su transform, rotate y transform-origin.
function localAPantalla(el, x, y) {
    if (typeof DOMMatrix === "undefined") {
        return null;
    }
    const estilo = getComputedStyle(el);
    const [ox, oy] = estilo.transformOrigin.split(" ").map(parseFloat);
    let matriz = new DOMMatrix();
    matriz = matriz.translate(ox, oy);
    if (estilo.translate && estilo.translate !== "none") {
        const [tx = 0, ty = 0] = estilo.translate.split(" ").map(parseFloat);
        matriz = matriz.translate(tx, ty);
    }
    if (estilo.rotate && estilo.rotate !== "none") {
        matriz = matriz.rotate(parseFloat(estilo.rotate));
    }
    if (estilo.scale && estilo.scale !== "none") {
        const [sx, sy = sx] = estilo.scale.split(" ").map(parseFloat);
        matriz = matriz.scale(sx, sy);
    }
    if (estilo.transform && estilo.transform !== "none") {
        matriz = matriz.multiply(new DOMMatrix(estilo.transform));
    }
    matriz = matriz.translate(-ox, -oy);
    const p = matriz.transformPoint(new DOMPoint(x, y));
    // Origen del elemento sin transformar, en pantalla.
    let left = 0;
    let top = 0;
    let nodo = el;
    while (nodo) {
        left += nodo.offsetLeft - (nodo.scrollLeft || 0);
        top += nodo.offsetTop - (nodo.scrollTop || 0);
        nodo = nodo.offsetParent;
    }
    return { x: left + p.x - window.scrollX, y: top + p.y - window.scrollY };
}

export function moduloDisparo01(root = document) {
    root.querySelectorAll(".moduloDisparo01").forEach(iniciar);
}
