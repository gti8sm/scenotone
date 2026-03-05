<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Entraînement', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(($baseUrl ?? '') . '/assets/css/app.css', ENT_QUOTES, 'UTF-8') ?>">
  <script defer src="<?= htmlspecialchars(($baseUrl ?? '') . '/assets/js/training.js', ENT_QUOTES, 'UTF-8') ?>"></script>
</head>
<body>
  <div class="page">
    <div class="container">
      <section class="card">
        <div class="card-body">
          <header class="header">
            <div class="title-wrap">
              <h1 class="title"><?= htmlspecialchars((string)($playTitle ?? ''), ENT_QUOTES, 'UTF-8') ?></h1>
              <p class="subtitle">Rôle : <strong><?= htmlspecialchars((string)($characterName ?? ''), ENT_QUOTES, 'UTF-8') ?></strong> — seuil 80%</p>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
              <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/training/select?play_id=' . (int)($playId ?? 0), ENT_QUOTES, 'UTF-8') ?>">Changer</a>
              <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/', ENT_QUOTES, 'UTF-8') ?>">Accueil</a>
            </div>
          </header>

          <div class="section">
            <div class="stats" style="grid-template-columns: 1fr;">
              <?php foreach (($lines ?? []) as $line) : ?>
                <?php
                  $isPlayer = ((int)($line['character_id'] ?? 0) === (int)($characterId ?? 0));
                  $who = (string)($line['character_name'] ?? '');
                  $text = (string)($line['line_text'] ?? '');
                ?>
                <div class="stat" data-line>
                  <p class="stat-label"><?= htmlspecialchars($who, ENT_QUOTES, 'UTF-8') ?></p>

                  <?php if (!$isPlayer) : ?>
                    <p style="margin:10px 0 0; font-weight:800; color:#111827; line-height:1.5;">
                      <?= nl2br(htmlspecialchars($text, ENT_QUOTES, 'UTF-8')) ?>
                    </p>
                  <?php else : ?>
                    <textarea
                      data-expected="<?= htmlspecialchars($text, ENT_QUOTES, 'UTF-8') ?>"
                      rows="2"
                      style="width:100%; margin-top:10px; padding:10px; border-radius:12px; border:1px solid rgba(15,23,42,.18); font-weight:700;"
                      placeholder="Tape ta réplique..."
                    ></textarea>
                    <div style="display:flex; gap:10px; align-items:center; margin-top:10px; flex-wrap:wrap;">
                      <button class="btn btn-primary" type="button" data-validate>Valider</button>
                      <span data-result style="font-weight:800; color:#374151;"></span>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</body>
</html>
