<!doctype html>
<html lang="eu">
    <head>
        <?php require app_path("includes/gtm.php"); ?>
        <meta charset="UTF-8" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/eu/cookieen-kudeaketa")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/gestion-de-cookies")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/cookieen-kudeaketa")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/gestion-de-cookies")) ?>" />
        <title>Cookien kudeaketa | El Forajido Burger Wagon</title>
        <meta name="description" content="Zer cookie eta zer nabigatzaile-biltegiratze erabiltzen duen El Forajido Burger Wagon webguneak eta nola aldatu zure baimena." />
        <meta name="robots" content="index, follow" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="El Forajido Burger Wagon" />
        <meta property="og:title" content="Cookien kudeaketa | El Forajido Burger Wagon" />
        <meta property="og:description" content="Zer cookie eta zer nabigatzaile-biltegiratze erabiltzen duen El Forajido Burger Wagon webguneak eta nola aldatu zure baimena." />
        <meta property="og:url" content="<?= e(app_url("/eu/cookieen-kudeaketa")) ?>" />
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
                        <span aria-hidden="true">★</span> Lege-informazioa <span aria-hidden="true">★</span>
                        <span class="h2Especial-bis__raya" aria-hidden="true"></span>
                    </p>
                    <h1 class="header01-bis__titulo">Cookien kudeaketa</h1>
                    <p class="header01-bis__text">Zer gordetzen duen webgune honek zure nabigatzailean eta nola alda dezakezun.</p>
                </div>
            </div>
        </header>

        <main>
            <div class="sect02-bis">
                <div class="sect02-bis__contenido">
                    <div class="artLegal01">
                        <p class="artLegal01__fecha">Azken eguneratzea: 2026ko azaroaren 30a</p>

                        <section class="artLegal01__apartado" aria-labelledby="gestion-de-cookies-1-eu">
                            <h2 id="gestion-de-cookies-1-eu" class="artLegal01__titulo">1. Zer dira cookieak</h2>
                            <p>Cookieak webgune batek zure nabigatzailean gordetzen dituen fitxategi txikiak dira, bisiten artean informazioa gogoratzeko. Webgune honek nabigatzailearen tokiko biltegiratzea ere erabiltzen du, antzeko moduan funtzionatzen duena.</p>
                        </section>

                        <section class="artLegal01__apartado" aria-labelledby="gestion-de-cookies-2-eu">
                            <h2 id="gestion-de-cookies-2-eu" class="artLegal01__titulo">2. Baimen-paneleko cookieak</h2>
                            <p>Webgune honetako cookieen baimena cookieLAD bidez kudeatzen da (<a href="https://webda.eus/" target="_blank" rel="noopener noreferrer">webda.eus<span class="artLegal01__oculto"> (fitxa berri batean irekitzen da)</span></a>). Haren panelak bost kategoriatan biltzen ditu cookieak. Hau da kategoria bakoitzerako erakusten duen informazioa:</p>
                            <h3 class="artLegal01__subtitulo">Beharrezko cookieak</h3>
                            <p>Cookie hauek webgunearen oinarrizko funtzionamendua ahalbidetzen dute, hala nola nabigazioa, segurtasuna, eremu seguruetarako sarbidea eta lehentasunak gordetzea. Ez dute baimenik behar eta ezin dira desaktibatu.</p>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Cookiea</th>
                                            <th scope="col">Hornitzailea</th>
                                            <th scope="col">Helburua</th>
                                            <th scope="col">Iraupena</th>
                                            <th scope="col">Hirugarrenak</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>cookie_LAD</code></td>
                                            <td>Uneko webgunea</td>
                                            <td>Erabiltzailearen baimen-lehentasunak gordetzen ditu.</td>
                                            <td>90 egun</td>
                                            <td>Ez</td>
                                        </tr>
                                        <tr>
                                            <td><code>PHPSESSID</code></td>
                                            <td>Uneko webgunea</td>
                                            <td>Erabiltzailearen saioa webgunean mantentzen du.</td>
                                            <td>Saioa</td>
                                            <td>Ez</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <h3 class="artLegal01__subtitulo">Pertsonalizazio-cookieak</h3>
                            <p>Zure aukerak gogoratzeko balio dute, hala nola hizkuntza, eskualdea edo diseinua, esperientzia egokitua eskaintzeko. Webgunearen funtzionalitatea hobetzen dute, baina zure berariazko baimena behar dute.</p>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Izena</th>
                                            <th scope="col">Iraupena</th>
                                            <th scope="col">Deskribapena</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>cookie_custom</code></td>
                                            <td>90 egun</td>
                                            <td>Erabiltzailearen konfigurazio pertsonalizatua gordetzen du (hizkuntza, eskualdea...)</td>
                                        </tr>
                                        <tr>
                                            <td><code>cookie_custom_lang</code></td>
                                            <td>90 egun</td>
                                            <td>Erabiltzaileak hautatutako hizkuntza</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <h3 class="artLegal01__subtitulo">Analitika-cookieak</h3>
                            <p>Webgunearen erabilerari buruzko informazio anonimoa biltzen dute erabiltzaileek nola elkarreragiten duten ulertzeko eta edukia hobetzeko. Zure berariazko baimena ematen baduzu bakarrik aktibatzen dira.</p>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Cookiearen izena</th>
                                            <th scope="col">Hornitzailea</th>
                                            <th scope="col">Helburua</th>
                                            <th scope="col">Iraupena</th>
                                            <th scope="col">Hirugarrenak</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>cookie_analytics</code></td>
                                            <td>Uneko webgunea</td>
                                            <td>Analitika-cookieen onarpena gordetzen du.</td>
                                            <td>90 egun</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>_ga</code></td>
                                            <td>google.com</td>
                                            <td>Erabiltzaileak modu bakarrean identifikatzen ditu analisi estatistikorako.</td>
                                            <td>2 urte</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>_ga_*</code></td>
                                            <td>google.com</td>
                                            <td>Erabiltzailearen saioaren egoera mantentzen du GA4n.</td>
                                            <td>2 urte</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>_gid</code></td>
                                            <td>google.com</td>
                                            <td>Egun berean erabiltzaileak bereizten ditu analisi estatistikorako.</td>
                                            <td>24 ordu</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>_gat</code></td>
                                            <td>google.com</td>
                                            <td>Google Analytics zerbitzarietarako eskaera kopurua mugatzen du.</td>
                                            <td>Minutu 1</td>
                                            <td>Bai</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <h3 class="artLegal01__subtitulo">Marketin-cookieak</h3>
                            <p>Cookie hauek zure nabigazio-portaeran oinarritutako iragarki pertsonalizatuak erakustea ahalbidetzen dute, webgune honetan eta beste batzuetan. Google Ads (SEM) kanpainen errendimendua neurtzeko ere erabiltzen dira, bisitak eta bihurketak esleituz eta publizitate-eraginkortasuna hobetuz. Cookie hauek zure berariazko baimena behar dute eta ez diote webgunearen funtzionamendu teknikoari eragiten.</p>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Cookiearen izena</th>
                                            <th scope="col">Hornitzailea</th>
                                            <th scope="col">Helburua</th>
                                            <th scope="col">Iraupena</th>
                                            <th scope="col">Hirugarrenak</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>cookie_marketing</code></td>
                                            <td>Uneko webgunea</td>
                                            <td>Publizitate-cookieen onarpena gordetzen du.</td>
                                            <td>90 egun</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>IDE</code></td>
                                            <td>doubleclick.net</td>
                                            <td>Hirugarrenen webguneetan iragarki egokiak erakusteko eta haien eraginkortasuna neurtzeko erabiltzen da.</td>
                                            <td>13 hilabete</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>test_cookie</code></td>
                                            <td>doubleclick.net</td>
                                            <td>Erabiltzailearen nabigatzaileak publizitatea erakusteko cookieak onartzen dituen egiaztatzen du.</td>
                                            <td>15 minutu</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>_gcl_au</code></td>
                                            <td>Uneko webgunea</td>
                                            <td>Google Ads erabiltzen duten webguneetako publizitate-kanpainen eraginkortasuna neurtzeko erabiltzen da.</td>
                                            <td>90 egun</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>ANID</code></td>
                                            <td>google.com</td>
                                            <td>Google-n eta webgune elkartuetan iragarki pertsonalizatuak erakusteko erabiltzen da.</td>
                                            <td>13 hilabete</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>NID</code></td>
                                            <td>google.com</td>
                                            <td>Erabiltzailearen lehentasunak gordetzen ditu Google zerbitzuetako iragarkiak pertsonalizatzeko.</td>
                                            <td>6 hilabete</td>
                                            <td>Bai</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <h3 class="artLegal01__subtitulo">Cookie sozialak</h3>
                            <p>YouTube, X edo Facebook bezalako plataformen funtzioak integratzen dituzte. Zure jarduera jarrai dezakete publizitate-helburuetarako, webgune honetatik kanpo ere. Aktibatzeko zure aurretiko baimena behar da.</p>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Cookiearen izena</th>
                                            <th scope="col">Hornitzailea</th>
                                            <th scope="col">Helburua</th>
                                            <th scope="col">Iraupena</th>
                                            <th scope="col">Hirugarrenak</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>cookie_social</code></td>
                                            <td>Uneko webgunea</td>
                                            <td>Publizitate-cookieen onarpena gordetzen du.</td>
                                            <td>90 egun</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>VISITOR_INFO1_LIVE</code></td>
                                            <td>youtube.com</td>
                                            <td>Erabiltzailearen banda-zabalera estimatzen saiatzen da bideoaren kalitatea egokitzeko.</td>
                                            <td>6 hilabete</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>YSC</code></td>
                                            <td>youtube.com</td>
                                            <td>ID bakarra erregistratzen du erabiltzaileak ikusitako bideoen estatistikak mantentzeko.</td>
                                            <td>Saioa</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>PREF</code></td>
                                            <td>youtube.com</td>
                                            <td>Hizkuntza eta bideo-erreproduzitzailearen beste konfigurazio batzuk gordetzen ditu.</td>
                                            <td>8 hilabete</td>
                                            <td>Bai</td>
                                        </tr>
                                        <tr>
                                            <td><code>CONSENT</code></td>
                                            <td>youtube.com</td>
                                            <td>Google zerbitzuetarako erabiltzailearen baimen-egoera erregistratzen du.</td>
                                            <td>2 urte</td>
                                            <td>Bai</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <h3 class="artLegal01__subtitulo">Zer sortzen den gaur webgune honetan</h3>
                            <p>Kategoria guztiak onartzean, webgune honek zure aukera gordetzen duten berezko cookieak bakarrik sortzen ditu: <code>cookie_LAD</code>, <code>cookie_custom</code>, <code>cookie_custom_lang</code>, <code>cookie_analytics</code>, <code>cookie_marketing</code> eta <code>cookie_social</code>, guztiak 90 eguneko iraupenarekin. Aukerako kategoriak baztertzen badituzu, <code>cookie_LAD</code> bakarrik gordetzen da.</p>
                            <p>Oraingoz webguneak ez du Google Analytics, Google Ads edo YouTube bideorik erabiltzen, ezta PHP saiorik irekitzen ere; beraz, zerbitzu horien cookieak (<code>_ga</code>, <code>IDE</code>, <code>YSC</code>, <code>PHPSESSID</code>…) ez dira sortzen. Etorkizunean gehitzen badira, zure baimenarekin bakarrik aktibatuko dira. Instagram eta TikTok-erako estekak esteka arruntak dira: ez dute sare horietako edukirik kargatzen webgune honetan.</p>
                        </section>

                        <section class="artLegal01__apartado" aria-labelledby="gestion-de-cookies-3-eu">
                            <h2 id="gestion-de-cookies-3-eu" class="artLegal01__titulo">3. Nabigatzailearen tokiko biltegiratzea</h2>
                            <div class="artLegal01__tabla">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Izena</th>
                                            <th scope="col">Hornitzailea</th>
                                            <th scope="col">Helburua</th>
                                            <th scope="col">Iraupena</th>
                                            <th scope="col">Hirugarrenak</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>elForajido.carrito</code></td>
                                            <td>Uneko webgunea</td>
                                            <td>Zure saskiko hanburgesak gordetzen ditu nabigatzen duzun bitartean.</td>
                                            <td>Egun 1 saskiko azken aldaketatik (edo hustu arte)</td>
                                            <td>Ez</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p>Ez da cookie bat, nabigatzailearen tokiko biltegiratzea baizik. Teknikoa eta beharrezkoa da saskiak funtziona dezan; beraz, ez du zure baimenik behar. Ez da inoiz zerbitzarira bidaltzen, zuk eskaera bat bidaltzen duzunean izan ezik.</p>
                        </section>

                        <section class="artLegal01__apartado" aria-labelledby="gestion-de-cookies-4-eu">
                            <h2 id="gestion-de-cookies-4-eu" class="artLegal01__titulo">4. Nola aldatu edo erretiratu zure baimena</h2>
                            <p>Webgunean lehen aldiz sartzen zarenean, cookieen panela agertzen da; bertan, kategoria bakoitza onartu, baztertu edo aukeratu dezakezu. Zure aukera edozein unetan alda dezakezu panel horretatik bertatik:</p>
                            <p><button class="artLegal01__boton" type="button" data-artlegal01-cookies hidden>Konfiguratu cookieak</button></p>
                            <p>Cookieak zure nabigatzailearen ezarpenetatik ere ezaba edo blokea ditzakezu:</p>
                            <ul>
                                <li><a href="https://support.google.com/chrome/answer/95647?hl=es" target="_blank" rel="noopener noreferrer">Google Chrome<span class="artLegal01__oculto"> (fitxa berri batean irekitzen da)</span></a></li>
                                <li><a href="https://support.mozilla.org/es/kb/Borrar%20cookies" target="_blank" rel="noopener noreferrer">Mozilla Firefox<span class="artLegal01__oculto"> (fitxa berri batean irekitzen da)</span></a></li>
                                <li><a href="https://support.apple.com/es-es/guide/safari/sfri11471/mac" target="_blank" rel="noopener noreferrer">Safari<span class="artLegal01__oculto"> (fitxa berri batean irekitzen da)</span></a></li>
                                <li><a href="https://support.microsoft.com/es-es/microsoft-edge/eliminar-las-cookies-en-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" target="_blank" rel="noopener noreferrer">Microsoft Edge<span class="artLegal01__oculto"> (fitxa berri batean irekitzen da)</span></a></li>
                            </ul>
                            <p>Tokiko biltegiratzea blokeatzen baduzu, saskiak ezin izango du zure eskaera orrien artean gorde.</p>
                        </section>

                        <section class="artLegal01__apartado" aria-labelledby="gestion-de-cookies-5-eu">
                            <h2 id="gestion-de-cookies-5-eu" class="artLegal01__titulo">5. Informazio gehiago</h2>
                            <p>Cookieen bidez lortzen diren datu pertsonalak <a href="<?= url("/eu/pribatutasun-politika") ?>">pribatutasun-politikaren</a> arabera tratatzen dira. Edozein zalantza baduzu, idatzi iezaguzu <a href="mailto:hola@elforajido.es">hola@elforajido.es</a> helbidera.</p>
                        </section>
                    </div>
                </div>
            </div>
        </main>

        <?php require app_path("includes/eu/footer02.php"); ?>
        <?php require app_path("includes/eu/carrito.php"); ?>
    </body>
</html>
