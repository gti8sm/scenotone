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

          <div class="section">
            <div class="stat">
              <p class="stat-label">Aide — configurer un moteur LLM (OpenAI / Anthropic)</p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                L'option <strong>LLM</strong> servira à envoyer le texte extrait du script vers un modèle, avec un prompt strict, pour recevoir un JSON du type
                <strong>[{ personnage, texte }]</strong>.
              </p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                Pour l'hébergement cPanel, la bonne pratique est :
              </p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                1) Créer une clé API chez le fournisseur (OpenAI/Anthropic).
              </p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                2) Stocker cette clé dans <strong>config/config.local.php</strong> (jamais dans Git).
              </p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                Pour Anthropic, définir aussi <strong>llm.provider = anthropic</strong> et un modèle Claude.
              </p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                3) Sélectionner <strong>LLM</strong> ici, puis relancer l'import d'un script.
              </p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                À intégrer ensuite :
                endpoint HTTP (cURL) vers l'API, gestion des erreurs/quotas, et (optionnel) un mode “dry-run” pour valider le JSON avant insertion DB.
              </p>
            </div>
          </div>

          <div class="section">
            <div class="stat">
              <p class="stat-label">Aide — configurer AWS Textract (PDF)</p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                L'option <strong>Textract</strong> sera utilisée pour extraire le texte des PDF (notamment scannés).
                Il faudra fournir dans <strong>config/config.local.php</strong> : région, access key, secret key (ou un mécanisme IAM équivalent).
              </p>
            </div>
          </div>

          <div class="section">
            <div class="stat">
              <p class="stat-label">Aide — configurer AWS Polly (Souffleur audio)</p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                Le mode <strong>Souffleur audio</strong> utilise Polly pour lire les répliques des autres personnages.
                Sur cPanel, il faut :
              </p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                1) Installer les dépendances Composer (dossier <strong>vendor/</strong>) incluant <strong>aws/aws-sdk-php</strong>.
              </p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                2) Renseigner dans <strong>config/config.local.php</strong> : région + clés AWS + activer Polly.
              </p>
              <p style="margin:10px 0 0; color:#374151; font-weight:700; line-height:1.6;">
                3) L'audio est mis en cache dans <strong>storage/cache/polly</strong> pour éviter de régénérer.
              </p>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</body>
</html>
