<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Souffleur audio', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(($baseUrl ?? '') . '/assets/css/app.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
  <div class="page">
    <div class="container">
      <section class="card">
        <div class="card-body">
          <header class="header">
            <div class="title-wrap">
              <h1 class="title">Souffleur audio</h1>
              <p class="subtitle">Polly lit les autres personnages, pause sur toi</p>
            </div>
            <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/', ENT_QUOTES, 'UTF-8') ?>">Accueil</a>
          </header>

          <div class="section">
            <div class="stats" style="grid-template-columns: 1fr;">
              <div class="stat">
                <p class="stat-label">Pièce</p>
                <form method="get" action="<?= htmlspecialchars(($baseUrl ?? '') . '/prompter/select', ENT_QUOTES, 'UTF-8') ?>">
                  <select name="play_id" onchange="this.form.submit()" style="width:100%; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18);">
                    <option value="">-- Choisir --</option>
                    <?php foreach (($plays ?? []) as $p) : ?>
                      <option value="<?= (int)$p['id'] ?>" <?= ((int)($playId ?? 0) === (int)$p['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string)$p['title'], ENT_QUOTES, 'UTF-8') ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </div>

              <?php if (!empty($playId) && !empty($characters)) : ?>
                <div class="stat">
                  <p class="stat-label">Personnage (<?= htmlspecialchars((string)($playTitle ?? ''), ENT_QUOTES, 'UTF-8') ?>)</p>
                  <div class="stats" style="grid-template-columns: 1fr;">
                    <?php foreach ($characters as $c) : ?>
                      <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/prompter/play?play_id=' . (int)$playId . '&character_id=' . (int)$c['id'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars((string)$c['name'], ENT_QUOTES, 'UTF-8') ?>
                        (<?= (int)($c['total_lines'] ?? 0) ?>)
                      </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php elseif (!empty($playId)) : ?>
                <div class="stat">
                  <p class="stat-label">Personnage</p>
                  <p style="margin:10px 0 0; color:#374151; font-weight:700;">Aucun personnage trouvé pour cette pièce.</p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</body>
</html>
