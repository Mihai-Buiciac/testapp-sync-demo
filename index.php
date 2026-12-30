<?php
$version = 'v1';
$deployedAt = date('Y-m-d H:i:s T');
?>
<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Test sincronizare cPanel</title>
  <style>
    body { font: 16px/1.5 system-ui, sans-serif; max-width: 720px; margin: 4rem auto; padding: 0 1rem; color: #172033; }
    main { border: 1px solid #d5dbea; border-radius: 12px; padding: 2rem; }
    .version { display: inline-block; background: #e8f2ff; padding: .3rem .7rem; border-radius: 999px; font-weight: 700; }
  </style>
</head>
<body>
  <main>
    <h1>Aplicația de test este online</h1>
    <p>Pagina aceasta verifică publicarea unei aplicații PHP prin GitHub și cPanel.</p>
    <p>Versiune: <span class="version"><?= htmlspecialchars($version, ENT_QUOTES, 'UTF-8') ?></span></p>
    <p>Ora serverului: <?= htmlspecialchars($deployedAt, ENT_QUOTES, 'UTF-8') ?></p>
  </main>
</body>
</html>
