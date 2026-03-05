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
              <h1 class="title">Assistant d'installation</h1>
              <p class="subtitle">Configuration DB, site et admin</p>
            </div>
            <div class="pill">cPanel</div>
          </header>

          <?php if (!empty($errors) && is_array($errors)) : ?>
            <div class="section">
              <div class="stat" style="border-color: rgba(239, 68, 68, 0.35);">
                <p class="stat-label" style="color:#b91c1c;">Erreurs</p>
                <?php foreach ($errors as $err) : ?>
                  <p style="margin:8px 0 0; color:#991b1b; font-weight:700;">
                    <?= htmlspecialchars((string)$err, ENT_QUOTES, 'UTF-8') ?>
                  </p>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <form class="section" method="post" action="<?= htmlspecialchars(($baseUrl ?? '') . '/install', ENT_QUOTES, 'UTF-8') ?>">
            <div class="stats" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
              <div class="stat">
                <p class="stat-label">DB Host</p>
                <input name="db_host" value="localhost" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
              </div>
              <div class="stat">
                <p class="stat-label">DB Port</p>
                <input name="db_port" value="3306" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
              </div>
              <div class="stat">
                <p class="stat-label">DB Name</p>
                <input name="db_name" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
              </div>
              <div class="stat">
                <p class="stat-label">DB User</p>
                <input name="db_user" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
              </div>
              <div class="stat">
                <p class="stat-label">DB Pass</p>
                <input type="password" name="db_pass" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
              </div>
              <div class="stat">
                <p class="stat-label">Titre du site</p>
                <input name="site_title" value="Scènotone" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
              </div>
              <div class="stat">
                <p class="stat-label">Admin — Nom</p>
                <input name="admin_nom" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
              </div>
              <div class="stat">
                <p class="stat-label">Admin — Email</p>
                <input type="email" name="admin_email" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
              </div>
              <div class="stat" style="grid-column: 1 / -1;">
                <p class="stat-label">Admin — Mot de passe</p>
                <input type="password" name="admin_pass" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
              </div>
            </div>

            <div class="section">
              <button class="btn btn-primary" type="submit" style="width:100%;">Installer</button>
            </div>
          </form>
        </div>
      </section>
    </div>
  </div>
</body>
</html>
