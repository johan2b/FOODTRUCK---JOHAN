<?php if (env("COOKIELAD_API_KEY", "") !== ""): ?>
    <script defer src="https://webda.eus/apis/cookielad/loader.js?key=<?= e(rawurlencode(env("COOKIELAD_API_KEY"))) ?>&amp;color=b5241c&amp;v=1.799"></script>
<?php endif; ?>

<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-NGLP6LRF"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>

