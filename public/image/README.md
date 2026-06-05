Placez ici les images utilisées par l'application (logos, avatars, icônes, etc.).

Recommandation :
- Stockez les fichiers d'images dans `public/image/`.
- Référencez-les dans vos vues Blade avec le helper `asset()`, par exemple :

  <img src="{{ asset('image/sca.png') }}" alt="Logo">

- Après avoir ajouté des fichiers, vérifiez que les permissions du dossier permettent l'accès par le serveur web.

Exemple :
- `public/image/sca.png` — avatar pour la secrétaire
- `public/image/logo.png` — logo de l'établissement
