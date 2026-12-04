<!doctype html>
<html lang="es">
    <head>
        <?php require app_path("includes/gtm.php"); ?>
        <meta charset="UTF-8" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/es/gestion-de-cookies")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/gestion-de-cookies")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/cookieen-kudeaketa")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/gestion-de-cookies")) ?>" />
        <title>Gestión de cookies | El Forajido Burger Wagon</title>
        <meta name="description" content="Qué cookies y qué almacenamiento del navegador usa la web de El Forajido Burger Wagon y cómo cambiar tu consentimiento." />
        <meta name="robots" content="index, follow" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="El Forajido Burger Wagon" />
        <meta property="og:title" content="Gestión de cookies | El Forajido Burger Wagon" />
        <meta property="og:description" content="Qué cookies y qué almacenamiento del navegador usa la web de El Forajido Burger Wagon y cómo cambiar tu consentimiento." />
        <meta property="og:url" content="<?= e(app_url("/es/gestion-de-cookies")) ?>" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav02.php"); ?>

        <header class="header01-bis header01-bis--centrado">
            <div class="header01-bis__inner">
                <div class="header01-bis__content">
                    <p class="h2Especial-bis">
                        <span class="h2Especial-bis__raya" aria-hidden="true"></span>
                        <span aria-hidden="true">★</span> Información legal <span aria-hidden="true">★</span>
                        <span class="h2Especial-bis__raya" aria-hidden="true"></span>
                    </p>
                    <h1 class="header01-bis__titulo">Gestión de cookies</h1>
                    <p class="header01-bis__text">Qué guarda esta web en tu navegador y cómo puedes cambiarlo.</p>
                </div>
            </div>
        </header>

        <main>
            <div class="sect02-bis">
                <div class="sect02-bis__contenido">
                    <div class="artLegal01">
                        <p class="artLegal01__fecha">Última actualización: 30 de noviembre de 2026</p>

                        <section class="artLegal01__apartado" aria-labelledby="gestion-de-cookies-1-es">
                            <h2 id="gestion-de-cookies-1-es" class="artLegal01__titulo">1. Qué son las cookies</h2>
                            <p>Las cookies son pequeños archivos que una web guarda en tu navegador para recordar información entre visitas. Esta web también usa el almacenamiento local del navegador, que funciona de forma parecida.</p>
                        </section>

                        <section class="artLegal01__apartado" aria-labelledby="gestion-de-cookies-2-es">
                            <h2 id="gestion-de-cookies-2-es" class="artLegal01__titulo">2. Cookies del panel de consentimiento</h2>
                            <p>El consentimiento de cookies de esta web se gestiona con cookieLAD (<a href="https://webda.eus/" target="_blank" rel="noopener noreferrer">webda.eus<span class="artLegal01__oculto"> (se abre en una pestaña nueva)</span></a>). Su panel agrupa las cookies en cinco categorías. Esta es la información que muestra para cada una:</p>
                            <h3 class="artLegal01__subtitulo">Cookies necesarias</h3>
                            <p>Estas cookies permiten el funcionamiento básico del sitio, como la navegación, su seguridad, el acceso a áreas seguras y el guardado de preferencias. No requieren consentimiento y no pueden desactivarse.</p>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Cookie</th>
                                            <th scope="col">Proveedor</th>
                                            <th scope="col">Finalidad</th>
                                            <th scope="col">Duración</th>
                                            <th scope="col">Terceros</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>cookie_LAD</code></td>
                                            <td>Web actual</td>
                                            <td>Guarda las preferencias de consentimiento del usuario.</td>
                                            <td>90 días</td>
                                            <td>No</td>
                                        </tr>
                                        <tr>
                                            <td><code>PHPSESSID</code></td>
                                            <td>Web actual</td>
                                            <td>Mantiene la sesión del usuario en la web.</td>
                                            <td>Sesión</td>
                                            <td>No</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <h3 class="artLegal01__subtitulo">Cookies de personalización</h3>
                            <p>Permiten recordar tus elecciones, como idioma, región o diseño, para ofrecerte una experiencia adaptada. Su uso mejora la funcionalidad del sitio, pero requiere tu consentimiento explícito.</p>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Nombre</th>
                                            <th scope="col">Duración</th>
                                            <th scope="col">Descripción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>cookie_custom</code></td>
                                            <td>90 días</td>
                                            <td>Guarda configuración personalizada del usuario (idioma, región...)</td>
                                        </tr>
                                        <tr>
                                            <td><code>cookie_custom_lang</code></td>
                                            <td>90 días</td>
                                            <td>Idioma seleccionado por el usuario</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <h3 class="artLegal01__subtitulo">Cookies de analítica</h3>
                            <p>Recogen información anónima sobre el uso del sitio para entender cómo interactúan los usuarios y mejorar el contenido. Solo se activan si das tu consentimiento expreso.</p>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Nombre de la cookie</th>
                                            <th scope="col">Proveedor</th>
                                            <th scope="col">Finalidad</th>
                                            <th scope="col">Duración</th>
                                            <th scope="col">Terceros</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>cookie_analytics</code></td>
                                            <td>Web actual</td>
                                            <td>Guarda la aceptación de las cookies de analítica.</td>
                                            <td>90 días</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>_ga</code></td>
                                            <td>google.com</td>
                                            <td>Identifica a los usuarios de forma única para análisis estadístico.</td>
                                            <td>2 años</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>_ga_*</code></td>
                                            <td>google.com</td>
                                            <td>Mantiene el estado de la sesión del usuario en GA4.</td>
                                            <td>2 años</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>_gid</code></td>
                                            <td>google.com</td>
                                            <td>Distingue a los usuarios en un mismo día para análisis estadístico.</td>
                                            <td>24 horas</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>_gat</code></td>
                                            <td>google.com</td>
                                            <td>Limita el número de solicitudes a los servidores de Google Analytics.</td>
                                            <td>1 minuto</td>
                                            <td>Sí</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <h3 class="artLegal01__subtitulo">Cookies de marketing</h3>
                            <p>Estas cookies permiten mostrarte anuncios personalizados basados en tu comportamiento de navegación, tanto en esta web como en otras. También se utilizan para realizar seguimiento del rendimiento de nuestras campañas de Google Ads (SEM), atribuyendo visitas y conversiones, y mejorando la eficacia publicitaria. Estas cookies requieren tu consentimiento expreso y no afectan al funcionamiento técnico del sitio.</p>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Nombre de la cookie</th>
                                            <th scope="col">Proveedor</th>
                                            <th scope="col">Finalidad</th>
                                            <th scope="col">Duración</th>
                                            <th scope="col">Terceros</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>cookie_marketing</code></td>
                                            <td>Web actual</td>
                                            <td>Guarda la aceptación de las cookies de publicidad.</td>
                                            <td>90 días</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>IDE</code></td>
                                            <td>doubleclick.net</td>
                                            <td>Se utiliza para mostrar anuncios relevantes en sitios de terceros y medir su eficacia.</td>
                                            <td>13 meses</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>test_cookie</code></td>
                                            <td>doubleclick.net</td>
                                            <td>Comprueba si el navegador del usuario acepta cookies para mostrar publicidad.</td>
                                            <td>15 minutos</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>_gcl_au</code></td>
                                            <td>Web actual</td>
                                            <td>Se utiliza para medir la eficacia de las campañas publicitarias en sitios web que utilizan Google Ads.</td>
                                            <td>90 días</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>ANID</code></td>
                                            <td>google.com</td>
                                            <td>Se usa para mostrar anuncios personalizados en Google y sitios asociados.</td>
                                            <td>13 meses</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>NID</code></td>
                                            <td>google.com</td>
                                            <td>Almacena preferencias del usuario para personalizar los anuncios en los servicios de Google.</td>
                                            <td>6 meses</td>
                                            <td>Sí</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <h3 class="artLegal01__subtitulo">Cookies sociales</h3>
                            <p>Integran funciones de plataformas como YouTube, X o Facebook. Pueden rastrear tu actividad para fines publicitarios incluso fuera de esta web. Su activación requiere tu consentimiento previo.</p>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Nombre de la cookie</th>
                                            <th scope="col">Proveedor</th>
                                            <th scope="col">Finalidad</th>
                                            <th scope="col">Duración</th>
                                            <th scope="col">Terceros</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>cookie_social</code></td>
                                            <td>Web actual</td>
                                            <td>Guarda la aceptación de las cookies de publicidad.</td>
                                            <td>90 días</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>VISITOR_INFO1_LIVE</code></td>
                                            <td>youtube.com</td>
                                            <td>Intenta estimar el ancho de banda del usuario para ajustar la calidad del vídeo.</td>
                                            <td>6 meses</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>YSC</code></td>
                                            <td>youtube.com</td>
                                            <td>Registra un ID único para mantener estadísticas de los vídeos vistos por el usuario.</td>
                                            <td>Sesión</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>PREF</code></td>
                                            <td>youtube.com</td>
                                            <td>Almacena preferencias como idioma y otras configuraciones del reproductor de vídeo.</td>
                                            <td>8 meses</td>
                                            <td>Sí</td>
                                        </tr>
                                        <tr>
                                            <td><code>CONSENT</code></td>
                                            <td>youtube.com</td>
                                            <td>Registra el estado del consentimiento del usuario para servicios de Google.</td>
                                            <td>2 años</td>
                                            <td>Sí</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <h3 class="artLegal01__subtitulo">Qué se crea hoy en esta web</h3>
                            <p>Al aceptar todas las categorías, esta web solo crea las cookies propias que guardan tu elección: <code>cookie_LAD</code>, <code>cookie_custom</code>, <code>cookie_custom_lang</code>, <code>cookie_analytics</code>, <code>cookie_marketing</code> y <code>cookie_social</code>, todas con una duración de 90 días. Si rechazas las categorías opcionales, solo se guarda <code>cookie_LAD</code>.</p>
                            <p>La web no utiliza por ahora Google Analytics, Google Ads ni vídeos de YouTube, ni abre sesiones PHP, así que las cookies de esos servicios (<code>_ga</code>, <code>IDE</code>, <code>YSC</code>, <code>PHPSESSID</code>…) no llegan a crearse. Si se incorporan en el futuro, solo se activarán con tu consentimiento. Los enlaces a Instagram y TikTok son enlaces normales: no cargan contenido de esas redes en esta web.</p>
                        </section>

                        <section class="artLegal01__apartado" aria-labelledby="gestion-de-cookies-3-es">
                            <h2 id="gestion-de-cookies-3-es" class="artLegal01__titulo">3. Almacenamiento local del navegador</h2>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Nombre</th>
                                            <th scope="col">Proveedor</th>
                                            <th scope="col">Finalidad</th>
                                            <th scope="col">Duración</th>
                                            <th scope="col">Terceros</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>elForajido.carrito</code></td>
                                            <td>Web actual</td>
                                            <td>Guarda las hamburguesas de tu carrito mientras navegas.</td>
                                            <td>1 día desde el último cambio en el carrito (o hasta que lo vacíes)</td>
                                            <td>No</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p>No es una cookie, sino almacenamiento local del navegador. Es técnico y necesario para que el carrito funcione, por lo que no requiere tu consentimiento. Nunca se envía al servidor salvo cuando tú mandas un pedido.</p>
                        </section>

                        <section class="artLegal01__apartado" aria-labelledby="gestion-de-cookies-4-es">
                            <h2 id="gestion-de-cookies-4-es" class="artLegal01__titulo">4. Cómo cambiar o retirar tu consentimiento</h2>
                            <p>La primera vez que entras en la web aparece el panel de cookies, donde puedes aceptar, rechazar o elegir cada categoría. Puedes cambiar tu elección en cualquier momento desde ese mismo panel:</p>
                            <p><button class="artLegal01__boton" type="button" data-artlegal01-cookies hidden>Configurar cookies</button></p>
                            <p>También puedes borrar o bloquear las cookies desde la configuración de tu navegador:</p>
                            <ul>
                                <li><a href="https://support.google.com/chrome/answer/95647?hl=es" target="_blank" rel="noopener noreferrer">Google Chrome<span class="artLegal01__oculto"> (se abre en una pestaña nueva)</span></a></li>
                                <li><a href="https://support.mozilla.org/es/kb/Borrar%20cookies" target="_blank" rel="noopener noreferrer">Mozilla Firefox<span class="artLegal01__oculto"> (se abre en una pestaña nueva)</span></a></li>
                                <li><a href="https://support.apple.com/es-es/guide/safari/sfri11471/mac" target="_blank" rel="noopener noreferrer">Safari<span class="artLegal01__oculto"> (se abre en una pestaña nueva)</span></a></li>
                                <li><a href="https://support.microsoft.com/es-es/microsoft-edge/eliminar-las-cookies-en-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" target="_blank" rel="noopener noreferrer">Microsoft Edge<span class="artLegal01__oculto"> (se abre en una pestaña nueva)</span></a></li>
                            </ul>
                            <p>Si bloqueas el almacenamiento local, el carrito no podrá guardar tu pedido entre páginas.</p>
                        </section>

                        <section class="artLegal01__apartado" aria-labelledby="gestion-de-cookies-5-es">
                            <h2 id="gestion-de-cookies-5-es" class="artLegal01__titulo">5. Más información</h2>
                            <p>Los datos personales que se obtengan a través de las cookies se tratan según la <a href="<?= url("/es/politica-de-privacidad") ?>">política de privacidad</a>. Para cualquier duda, escríbenos a <a href="mailto:hola@elforajido.es">hola@elforajido.es</a>.</p>
                        </section>
                    </div>
                </div>
            </div>
        </main>

        <?php require app_path("includes/es/footer02.php"); ?>
        <?php require app_path("includes/es/carrito.php"); ?>
    </body>
</html>
