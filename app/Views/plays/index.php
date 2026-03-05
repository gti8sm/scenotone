<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Mes pièces', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(($baseUrl ?? '') . '/assets/css/app.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
  <div class="page">
    <div class="container">
      <section class="card">
        <div class="card-body">
          <header class="header">
            <div class="title-wrap">
              <h1 class="title">Mes pièces</h1>
              <p class="subtitle">Importer et gérer tes scripts</p>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
              <a class="btn btn-primary" href="<?= htmlspecialchars(($baseUrl ?? '') . '/plays/upload', ENT_QUOTES, 'UTF-8') ?>">Uploader</a>
              <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/logout', ENT_QUOTES, 'UTF-8') ?>">Déconnexion</a>
            </div>
          </header>

          <div class="section">
            <div class="stats" style="grid-template-columns: 1fr;">
              <?php if (empty($plays)) : ?>
                <div class="stat">
                  <p class="stat-label">Aucune pièce</p>
                  <p style="margin:10px 0 0; color:#374151; font-weight:700;">Commence par uploader un script.</p>
                </div>
              <?php else : ?>
                <?php foreach ($plays as $p) : ?>
                  <div class="stat">
                    <p class="stat-label"><?= htmlspecialchars((string)($p['author'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                    <p style="margin:10px 0 0; font-weight:800; color:#1d4ed8; font-size:18px;">
                      <?= htmlspecialchars((string)($p['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </p>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</body>
</html>
