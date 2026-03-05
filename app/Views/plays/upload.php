<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Upload script', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(($baseUrl ?? '') . '/assets/css/app.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
  <div class="page">
    <div class="container">
      <section class="card">
        <div class="card-body">
          <header class="header">
            <div class="title-wrap">
              <h1 class="title">Uploader un script</h1>
              <p class="subtitle">PDF ou DOCX</p>
            </div>
            <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/plays', ENT_QUOTES, 'UTF-8') ?>">Retour</a>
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

          <form class="section" method="post" enctype="multipart/form-data" action="<?= htmlspecialchars(($baseUrl ?? '') . '/plays/upload', ENT_QUOTES, 'UTF-8') ?>">
            <div class="stats" style="grid-template-columns: 1fr;">
              <div class="stat">
                <p class="stat-label">Titre</p>
                <input name="title" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);" required>
              </div>
              <div class="stat">
                <p class="stat-label">Auteur (optionnel)</p>
                <input name="author" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
              </div>
              <div class="stat">
                <p class="stat-label">Fichier</p>
                <input type="file" name="script" accept=".pdf,.docx" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);" required>
              </div>
            </div>

            <div class="section">
              <button class="btn btn-primary" type="submit" style="width:100%;">Analyser & importer</button>
            </div>
          </form>

          <div class="section">
            <div class="stat">
              <p class="stat-label">Note</p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.5;">
                Pour l'instant, l'import fonctionne surtout avec les <strong>DOCX</strong> (extraction locale).
                Le parsing avancé PDF/LLM/Textract arrive ensuite.
              </p>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</body>
</html>
