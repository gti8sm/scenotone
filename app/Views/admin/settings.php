<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Paramètres', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(($baseUrl ?? '') . '/assets/css/app.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
  <div class="page">
    <div class="container">
      <section class="card">
        <div class="card-body">
          <header class="header">
            <div class="title-wrap">
              <h1 class="title">Paramètres admin</h1>
              <p class="subtitle">Réglages techniques de l'application</p>
            </div>
            <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/', ENT_QUOTES, 'UTF-8') ?>">Accueil</a>
          </header>

          <form class="section" method="post" action="<?= htmlspecialchars(($baseUrl ?? '') . '/admin/settings', ENT_QUOTES, 'UTF-8') ?>">
            <div class="stats" style="grid-template-columns: 1fr;">
              <div class="stat">
                <p class="stat-label">Moteur de reconnaissance/parsing du script</p>
                <select name="script_parser_engine" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
                  <option value="stub" <?= ($engine ?? '') === 'stub' ? 'selected' : '' ?>>Stub (dev)</option>
                  <option value="llm" <?= ($engine ?? '') === 'llm' ? 'selected' : '' ?>>LLM (OpenAI/Anthropic) - à intégrer</option>
                  <option value="textract" <?= ($engine ?? '') === 'textract' ? 'selected' : '' ?>>AWS Textract - à intégrer</option>
                </select>
              </div>
            </div>

            <div class="section">
              <button class="btn btn-primary" type="submit" style="width:100%;">Enregistrer</button>
            </div>
          </form>
        </div>
      </section>
    </div>
  </div>
</body>
</html>
