<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Connexion', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(($baseUrl ?? '') . '/assets/css/app.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
  <div class="page">
    <div class="container">
      <section class="card">
        <div class="card-body">
          <header class="header">
            <div class="title-wrap">
              <h1 class="title">Connexion</h1>
              <p class="subtitle">Accéder à ton espace</p>
            </div>
            <div class="pill">Scènotone</div>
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

          <form class="section" method="post" action="<?= htmlspecialchars(($baseUrl ?? '') . '/login', ENT_QUOTES, 'UTF-8') ?>">
            <div class="stats" style="grid-template-columns: 1fr;">
              <div class="stat">
                <p class="stat-label">Email</p>
                <input type="email" name="email" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);" required>
              </div>
              <div class="stat">
                <p class="stat-label">Mot de passe</p>
                <input type="password" name="password" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);" required>
              </div>
            </div>

            <div class="section">
              <button class="btn btn-primary" type="submit" style="width:100%;">Se connecter</button>
            </div>
          </form>
        </div>
      </section>
    </div>
  </div>
</body>
</html>
