# Roadmap

## Prochaine version (Étape 2)
- UI/UX: fond dégradé bleu/violet, cards blanches arrondies, responsive mobile-first.
- Layout: header central, grille de statistiques, navigation en onglets/boutons.

## Étape 3
- Upload sécurisé PDF/DOCX (stockage `storage/uploads`).
- Extraction + parsing vers JSON (AWS Textract ou LLM) puis insertion DB.
- Sélection du personnage (rôle) par pièce.

## Étape 4
- Mode entraînement "Texte à trous" + tolérance (similarité/Levenshtein en JS).

## Étape 5
- Mode "Souffleur audio" (AWS Polly): lecture des autres personnages, pause automatique sur le joueur, bouton "Suivant" + barre espace.
