<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Scènotone', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(($baseUrl ?? '') . '/assets/css/app.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
  <div class="page">
    <div class="container">
      <section class="card">
        <div class="card-body">
          <header class="header">
            <div class="title-wrap">
              <h1 class="title">La pièce : <span style="font-weight:800;">Titre à définir</span></h1>
              <p class="subtitle">Acteur : <strong>Votre nom</strong></p>
            </div>
            <div class="pill">Projet en construction</div>
          </header>

          <div class="section">
            <div class="stats">
              <div class="stat">
                <p class="stat-label">Répliques totales</p>
                <p class="stat-value">0</p>
              </div>
              <div class="stat">
                <p class="stat-label">Personnages</p>
                <p class="stat-value">0</p>
              </div>
              <div class="stat">
                <p class="stat-label">Actes</p>
                <p class="stat-value">0</p>
              </div>
              <div class="stat">
                <p class="stat-label">Scènes</p>
                <p class="stat-value">0</p>
              </div>
            </div>
          </div>

          <div class="section">
            <nav class="nav" aria-label="Navigation">
              <a class="btn btn-primary" href="<?= htmlspecialchars(($baseUrl ?? '') . '/plays', ENT_QUOTES, 'UTF-8') ?>">Mes pièces</a>
              <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/plays/upload', ENT_QUOTES, 'UTF-8') ?>">Uploader</a>
              <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/training/select', ENT_QUOTES, 'UTF-8') ?>">Entraînement</a>
              <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/prompter/select', ENT_QUOTES, 'UTF-8') ?>">Souffleur audio</a>
              <?php if (!empty($isAdmin)) : ?>
                <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/admin/settings', ENT_QUOTES, 'UTF-8') ?>">Paramètres</a>
              <?php else : ?>
                <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/logout', ENT_QUOTES, 'UTF-8') ?>">Déconnexion</a>
              <?php endif; ?>
            </nav>
          </div>
        </div>
      </section>
    </div>
  </div>
</body>
</html>
