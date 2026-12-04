<?php
// Etiqueta de Google (Google Tag Manager). Va justo después de <head> en todas
// las vistas públicas. Solo se incluye con GTM_ID no vacío en .env, así el
// desarrollo local no envía visitas.
$gtmId = env("GTM_ID", "");
?>
<?php if ($gtmId !== ""): ?>
<?php // La vista ya indenta la línea del require: el primer script va sin sangría. ?>
<script async src="https://www.googletagmanager.com/gtm.js?id=<?= e(rawurlencode($gtmId)) ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag("js", new Date());
        </script>
<?php endif; ?>
