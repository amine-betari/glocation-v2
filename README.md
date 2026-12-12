# GLOCATION — migration Symfony 7.4

Cette application est la réécriture progressive de l'application Symfony 3.4 située à la racine du dépôt. L'ancienne application reste la référence fonctionnelle pendant la migration.

## État actuel

- Symfony 7.4 LTS et PHP 8.2+ ;
- Doctrine ORM 3 et EasyAdmin 5 ;
- lecture des sept entités historiques ;
- authentification compatible avec les comptes et mots de passe FOSUser existants ;
- CRUD véhicule, locataire et contrat ;
- interface française fidèle aux intitulés et colonnes de l'ancien back-office ;
- génération automatique du numéro de contrat et de la facture ;
- synchronisation de la facture lors de la modification du contrat ;
- génération PDF avec `wkhtmltopdf` ;
- validations historiques (unicité, champs obligatoires et cohérence des dates) ;
- connexion FOSUser compatible, option « se souvenir de moi » et réinitialisation du mot de passe ;
- suppression en cascade contrat/facture vérifiée ;
- parcours A–Z validé sur une copie de la base historique.

## Démarrage local

La base historique locale doit écouter sur `127.0.0.1:3307`. Les secrets locaux sont placés dans `.env.local`, qui n'est pas versionné.

```bash
cd modern
PHP_CLI_SERVER_WORKERS=4 php -S 127.0.0.1:8090 -t public public/index.php
```

L'application historique reste disponible sur `http://127.0.0.1:8088` et la version moderne sur `http://127.0.0.1:8090`.

Plusieurs workers sont nécessaires au serveur PHP local pour que `wkhtmltopdf` puisse charger les images HTTP pendant une requête PDF.

L'interface reste volontairement proche de l'ancienne application. Le redesign ergonomique et la nouvelle facture ne font pas partie de cette phase de migration.

## Vérifications

```bash
php bin/console lint:container
php bin/console lint:yaml config
php bin/console lint:twig templates
php bin/console doctrine:schema:validate --skip-sync
php bin/phpunit
composer validate --strict
composer audit
```

Ne jamais exécuter `doctrine:schema:update --force` sur la base historique. Doctrine propose uniquement de retirer le commentaire historique `(DC2Type:array)` du champ sérialisé `user.roles`. Ce changement n'est pas nécessaire : la migration lit et écrit volontairement le format FOSUser existant.

## Déploiement VPS classique

Le DocumentRoot du VirtualHost doit pointer vers `modern/public`. PHP-FPM 8.2 ou supérieur, les extensions PDO MySQL/Intl/mbstring/XML et `wkhtmltopdf` sont requis. Composer est verrouillé sur une plateforme PHP 8.2 afin d'empêcher l'installation accidentelle d'une dépendance réservée à PHP 8.3.

Les secrets de production doivent être fournis par des variables d'environnement ou un fichier `.env.prod.local` non versionné :

```dotenv
APP_ENV=prod
APP_DEBUG=0
APP_SECRET=une-valeur-longue-et-aleatoire
APP_TIMEZONE=Europe/Paris
DATABASE_URL="mysql://utilisateur:mot-de-passe@127.0.0.1:3306/glocation?serverVersion=8.0.0&charset=utf8mb4"
WKHTMLTOPDF_PATH=/usr/bin/wkhtmltopdf
MAILER_DSN="smtp://utilisateur:mot-de-passe@smtp.example.com:587"
MAILER_FROM=amine.betari@gmail.com
```

Adapter `serverVersion` à la version MySQL réellement installée sur le VPS.

### Basculement sans coupure

1. Sauvegarder la base et les fichiers de l'ancien hébergement.
2. Déployer `modern/` dans un nouveau répertoire sans modifier le site actif.
3. Configurer `.env.prod.local`, puis exécuter `composer install --no-dev --optimize-autoloader`.
4. Exécuter `APP_ENV=prod APP_DEBUG=0 php bin/console cache:clear` et vérifier la connexion, les listes et un PDF.
5. Mettre l'ancien site en maintenance le temps de la dernière sauvegarde/importation de base.
6. Basculer le DocumentRoot vers `modern/public`, puis refaire le test A–Z.
7. Conserver l'ancien répertoire et la dernière sauvegarde pour permettre un retour arrière immédiat.

Ne lancer ni migration Doctrine ni mise à jour automatique du schéma pendant le basculement.
