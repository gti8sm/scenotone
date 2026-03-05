# Changelog

## [0.6.4] - 2026-03-05
### Added
- Support du provider LLM "Anthropic" (API Messages) pour transformer le texte extrait en JSON `{personnage, texte}`.

## [0.6.1] - 2026-03-05
### Added
- Mapping des voix Polly par personnage (déterministe + override via setting JSON).
### Fixed
- Cache audio Polly: clé de cache basée sur (texte + voice).

## [0.6.0] - 2026-03-05
### Added
- Mode "Souffleur audio" : enchaînement des répliques (Polly pour les autres personnages), pause sur le joueur, bouton Suivant + barre espace.
- Endpoint audio Polly avec cache disque (`storage/cache/polly`).

## [0.5.0] - 2026-03-05
### Added
- Mode entraînement "Texte à trous" (sélection pièce/personnage, validation JS avec similarité/Levenshtein ~80%).

## [0.4.3] - 2026-03-05
### Added
- Extraction texte PDF via `smalot/pdfparser` (Composer) pour permettre l'import PDF.

## [0.4.2] - 2026-03-05
### Added
- Support du moteur de parsing LLM côté backend (appel API via cURL) quand l'option LLM est sélectionnée dans les Paramètres.

## [0.4.1] - 2026-03-05
### Added
- Aide à la configuration (Admin > Paramètres) pour préparer l'intégration LLM/Textract.

## [0.4.0] - 2026-03-05
### Added
- Auth session (login/logout) et pages associées.
- Espace admin: page Paramètres (choix moteur de parsing: stub/LLM/Textract).
- Gestion des pièces: liste + page upload.
- Upload PDF/DOCX (stockage) + extraction texte DOCX + parsing stub + insertion DB (plays/characters/lines).
- Migration DB: table `settings`.

## [0.3.0] - 2026-03-05
### Added
- Assistant d'installation (/install) : configuration DB, titre du site, création admin, verrouillage.
- Système de migrations DB : dossier `database/migrations` + endpoint `/migrate` protégé par token.
- Compatibilité déploiement en sous-dossier (base URL pour liens/assets).

## [0.2.0] - 2026-03-05
### Added
- UI scaffold (CSS vanilla) : fond dégradé bleu/violet, cards blanches arrondies, grille de stats et navigation.

## [0.1.0] - 2026-03-05
### Added
- Socle PHP cPanel-friendly avec point d’entrée `public/index.php` et routing minimal.
- Base MVC légère: `app/Core` (Router, Controller, Database), `app/Controllers`, `app/Views`.
- Fichier de configuration `config/config.php` (paramètres DB).
- Schéma MySQL/MariaDB dans `database/schema.sql` (users/plays/characters/lines).
