# Scènotone

Application web PHP/MySQL pour apprendre des textes de théâtre (upload script, parsing, entraînement “texte à trous”, souffleur audio).

## Déploiement sur cPanel (sous-dossier)

### Pré-requis
- PHP 8.x
- MySQL/MariaDB
- Extensions PHP recommandées:
  - `curl` (LLM)
  - `zip` (DOCX)
- Si tu veux PDF + Polly:
  - dépendances Composer (dossier `vendor/`) requises

### 1) Créer la base de données
Dans cPanel:
- **MySQL Databases**
- Créer:
  - une base (ex: `cpaneluser_scenotone`)
  - un utilisateur DB
  - lier l’utilisateur à la base (ALL PRIVILEGES)

### 2) Uploader l’application
Dans le gestionnaire de fichiers cPanel:
- Créer un dossier (ex: `public_html/scenotone/`)
- Uploader le code du projet dedans

Important:
- Le point d’entrée web est **`public/index.php`**.
- Sur cPanel, le plus simple est:
  - soit de mettre tout le projet dans `public_html/scenotone/`
  - et d’ouvrir l’URL: `https://ton-domaine.tld/scenotone/public/`

### 3) Droits / dossiers runtime
L’app écrit dans:
- `storage/uploads/`
- `storage/cache/`

Assure-toi que le dossier `storage/` est **inscriptible** par PHP.

### 4) Dépendances Composer (PDF + AWS Polly)
Les fonctionnalités suivantes nécessitent le dossier `vendor/`:
- Extraction PDF (`smalot/pdfparser`)
- AWS Polly (`aws/aws-sdk-php`)

Deux options:
- **Option A (recommandée si possible)**: exécuter `composer install --no-dev` sur le serveur (si ton hébergeur le permet).
- **Option B**: exécuter `composer install --no-dev` en local puis uploader le dossier `vendor/` sur le serveur.

L’app charge automatiquement `vendor/autoload.php` **si présent**.

### 5) Lancer l’assistant d’installation
Ouvre:
- `https://ton-domaine.tld/scenotone/public/`

Si l’app n’est pas installée, tu seras redirigé vers:
- `/install`

L’assistant:
- enregistre `config/config.local.php` (non versionné)
- crée `storage/installed.lock`
- exécute les migrations DB
- crée le compte admin

### 6) Migrations DB (mises à jour)
Après une mise à jour du code, si une migration DB est nécessaire:
- ouvrir `/migrate?token=...`

Le token est stocké dans:
- `config/config.local.php`

### 7) Configuration LLM (parsing)
Dans `config/config.local.php`:
- renseigner `llm.api_key` (+ modèle si besoin)

Puis dans l’app:
- Admin > Paramètres > choisir `LLM`

### 8) Configuration AWS Polly (souffleur audio)
Dans `config/config.local.php`:
- renseigner:
  - `aws.region`
  - `aws.access_key`
  - `aws.secret_key`
  - `polly.enabled = true`

L’audio est mis en cache dans:
- `storage/cache/polly/`

### 9) Conseils de sécurité
- Ne jamais committer `config/config.local.php`
- Éviter d’exposer l’URL de migration (token)
- Restreindre l’accès admin (mot de passe fort)
