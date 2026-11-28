# Nexora — solutions numériques

Landing page responsive pour Nexora, une startup fictive de Sousse. Projet pédagogique FIA3 réalisé à l'ISSAT Sousse par le Groupe 1, sous-groupe 2.

## Fonctionnalités

- HTML5 sémantique et CSS responsive, sans bibliothèque ni framework.
- Navigation adaptée au mobile, indicateur de section active et en-tête masqué pendant le défilement vers le bas.
- Carrousel de témoignages accessible, pilotable au clavier et au tactile, avec lecture automatique désactivable.
- Validation accessible du formulaire, enregistrement PHP/MySQL, notification e-mail au mieux et suivi des clics CTA.
- Offre promotionnelle sous forme de dialogue natif, avec mémorisation locale de sa fermeture.
- Révélation au défilement et compteurs animés, avec respect de la préférence de réduction des mouvements.
- Métadonnées Open Graph, données structurées Schema.org, fichier `robots.txt` et sitemap XML.

## Modules JavaScript ES6

- `js/main.js` : point d'entrée qui initialise les fonctionnalités.
- `js/modules/storage.js` : accès protégé au stockage local et préférence de mouvement réduit.
- `js/modules/menu.js` : comportement de l'en-tête, navigation mobile et scrollspy.
- `js/modules/carousel.js` : classe `Carousel` et commandes du carrousel.
- `js/modules/form.js` : validation, accessibilité et confirmation du formulaire.
- `js/modules/tracker.js` : envoi non bloquant des clics CTA à l'API.
- `js/modules/modal.js` : ouverture, fermeture et persistance de la boîte de dialogue.
- `js/modules/reveal.js` : apparition progressive des éléments.
- `js/modules/counters.js` : animation des statistiques.

## Lancement local avec XAMPP

Le formulaire, le suivi des clics et l'administration nécessitent PHP et MySQL ; Live Server seul ne suffit pas.

1. Copier le projet dans le dossier `htdocs` de XAMPP.
2. Démarrer Apache et MySQL dans le panneau de contrôle XAMPP.
3. Ouvrir phpMyAdmin, puis importer `database.sql`.
4. Visiter `http://localhost/<nom-du-dossier>/` et l'administration sur `http://localhost/<nom-du-dossier>/admin.php`.

La connexion utilise les paramètres MySQL XAMPP par défaut (utilisateur `root`, mot de passe vide). Pour les notifications, `api/contact.php` appelle `mail()` ; le succès ou l'échec est consigné sans contenu personnel dans `api/mail.log`. XAMPP/Windows peut nécessiter une configuration SMTP dans `php.ini`. L'adresse de réception `contact@nexora.example` est un domaine réservé à la démonstration et doit être remplacée pour un usage réel.

`admin.php` ne comporte pas d'authentification : gardez cette page sur un environnement local/de démonstration et ne l'exposez pas publiquement sans ajouter un contrôle d'accès.

## Vérification

Les pages peuvent être contrôlées avec le [validateur HTML du W3C](https://validator.w3.org/) et le [validateur CSS du W3C](https://jigsaw.w3.org/css-validator/). L'adresse de canonical et celles du sitemap correspondent au déploiement GitHub Pages prévu pour ce dépôt.
