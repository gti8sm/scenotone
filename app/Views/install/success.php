<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Installation', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(($baseUrl ?? '') . '/assets/css/app.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
  <div class="page">
    <div class="container">
      <section class="card">
        <div class="card-body">
          <header class="header">
            <div class="title-wrap">
              <h1 class="title">Installation terminée</h1>
              <p class="subtitle">Tu peux maintenant utiliser l'application</p>
            </div>
            <div class="pill">OK</div>
          </header>

          <div class="section">
            <div class="stat">
              <p class="stat-label">Migrations appliquées</p>
              <p style="margin:10px 0 0; font-weight:800; color:#1d4ed8;">
                <?= htmlspecialchars(is_array($ran ?? null) ? (string)count($ran) : '0', ENT_QUOTES, 'UTF-8') ?>
              </p>
            </div>
          </div>

          <div class="section">
            <div class="stat">
              <p class="stat-label">Mises à jour futures</p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.5;">
                Un token de migration a été enregistré dans <strong>config/config.local.php</strong>.
                Pour appliquer une mise à jour DB plus tard : <strong>/migrate?token=...</strong>
              </p>
            </div>
          </div>

          <div class="section">
            <a class="btn btn-primary" href="<?= htmlspecialchars(($baseUrl ?? '') . '/', ENT_QUOTES, 'UTF-8') ?>" style="display:block;">Aller à l'accueil</a>
          </div>
        </div>
      </section>
    </div>
  </div>
</body>
</html>
