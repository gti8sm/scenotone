# Roadmap

## Prérequis (déploiement)
- Assistant d'installation + migrations DB (fait).
- Documentation cPanel (fait).

## Prochaine version (Étape 2)
- UI/UX: fond dégradé bleu/violet, cards blanches arrondies, responsive mobile-first.
- Layout: header central, grille de statistiques, navigation en onglets/boutons.
- Reste à faire: écrans réels (Aperçu/Scènes/Entraînement/Souffleur) + intégration données dynamiques.

## Étape 3
- Upload sécurisé PDF/DOCX (stockage `storage/uploads`).
- Extraction + parsing vers JSON (AWS Textract ou LLM) puis insertion DB.
- Sélection du personnage (rôle) par pièce.
- Admin: page Paramètres (moteur parsing, clés API, etc.).
- Reste à faire: OCR PDF scannés (Textract) + support multi-fournisseurs LLM.

## Étape 4
- Mode entraînement "Texte à trous" + tolérance (similarité/Levenshtein en JS).
- Reste à faire: améliorer UX (progression, score global, navigation scène/acte) + persistance des résultats.

## Étape 5
- Mode "Souffleur audio" (AWS Polly): lecture des autres personnages, pause automatique sur le joueur, bouton "Suivant" + barre espace.
- Reste à faire: pré-chargement audio + commandes mobile.
