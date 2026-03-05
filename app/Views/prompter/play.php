<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Souffleur audio', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(($baseUrl ?? '') . '/assets/css/app.css', ENT_QUOTES, 'UTF-8') ?>">
  <script>
    window.SCENOTONE_PROMPTER = {
      baseUrl: <?= json_encode((string)($baseUrl ?? '')) ?>,
      playId: <?= (int)($playId ?? 0) ?>,
      characterId: <?= (int)($characterId ?? 0) ?>,
      lines: <?= json_encode($lines ?? [], JSON_UNESCAPED_UNICODE) ?>,
      voiceMap: <?= json_encode($voiceMap ?? (object)[], JSON_UNESCAPED_UNICODE) ?>
    };
  </script>
  <script defer src="<?= htmlspecialchars(($baseUrl ?? '') . '/assets/js/prompter.js', ENT_QUOTES, 'UTF-8') ?>"></script>
</head>
<body>
  <div class="page">
    <div class="container">
      <section class="card">
        <div class="card-body">
          <header class="header">
            <div class="title-wrap">
              <h1 class="title"><?= htmlspecialchars((string)($playTitle ?? ''), ENT_QUOTES, 'UTF-8') ?></h1>
              <p class="subtitle">Rôle : <strong><?= htmlspecialchars((string)($characterName ?? ''), ENT_QUOTES, 'UTF-8') ?></strong></p>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
              <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/prompter/select?play_id=' . (int)($playId ?? 0), ENT_QUOTES, 'UTF-8') ?>">Changer</a>
              <a class="btn" href="<?= htmlspecialchars(($baseUrl ?? '') . '/', ENT_QUOTES, 'UTF-8') ?>">Accueil</a>
            </div>
          </header>

          <div class="section">
            <div class="stats" style="grid-template-columns: 1fr;">
              <div class="stat">
                <p class="stat-label">Lecture</p>
                <p style="margin:10px 0 0; font-weight:800; color:#111827; line-height:1.5;" id="promptText">Prêt.</p>
                <p style="margin:10px 0 0; color:#374151; font-weight:700;" id="promptMeta"></p>
              </div>

              <div class="stat">
                <p class="stat-label">Contrôles</p>
                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">
                  <button class="btn btn-primary" type="button" id="btnNext">Suivant (Espace)</button>
                  <button class="btn" type="button" id="btnPlayPause">Pause</button>
                  <button class="btn" type="button" id="btnRepeat">Répéter</button>
                </div>
                <p style="margin:10px 0 0; color:#6b7280; font-weight:700; line-height:1.5;">
                  Le lecteur s'arrête automatiquement sur tes répliques : tu dis ton texte, puis appuie sur <strong>Suivant</strong>.
                </p>
              </div>

              <div class="stat">
                <p class="stat-label">Statut</p>
                <p style="margin:10px 0 0; font-weight:800;" id="promptStatus">—</p>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</body>
</html>
