# SHOP IT

Application web de gestion de commandes, clients, produits et comptes, construite avec PHP, FlightPHP, Twig et SQLite.

## Prérequis

- PHP 8.2 ou plus récent
- Composer
- Extensions PHP `pdo_sqlite` et `mbstring`

Vérifiez que les extensions sont disponibles avec :

```bash
php -m
```

## Installation

Depuis la racine du projet :

```bash
composer install
```

Le projet utilise SQLite. La configuration par défaut se trouve dans `app/config/config.php` et pointe vers `storage/shopify.db`. Si ce fichier de configuration n'existe pas encore, créez-le à partir du modèle :

```bash
cp app/config/config_sample.php app/config/config.php
```

Créez ensuite la base et chargez les données de démonstration :

```bash
php database/install.php
```

L'installateur applique uniquement `database/schema.sql`, puis `database/seed.sql`. Le schéma complet, y compris les statuts de commande et les images de produits, est défini dans ces deux fichiers ; aucun dossier de migrations séparé n'est nécessaire. Le fichier cible par défaut est `storage/shopify.db`; le dossier est créé automatiquement s'il n'existe pas.

Par sécurité, l'installateur refuse de remplacer une base existante. Pour réinitialiser une base après l'avoir sauvegardée, utilisez :

```bash
php database/install.php --force
```

Vous pouvez aussi fournir un autre chemin :

```bash
php database/install.php --database=storage/dev.db
```

`--force` remplace définitivement le fichier indiqué. Faites une sauvegarde avant de l'utiliser.

## Lancer le projet

```bash
composer start
```

Ouvrez ensuite [http://localhost:8000](http://localhost:8000). Le serveur PHP de développement utilise `public/router.php` pour envoyer les routes de l'application vers le contrôleur frontal tout en servant directement les fichiers statiques. Pour Apache, configurez `public/` comme DocumentRoot et activez `mod_rewrite` afin que `public/.htaccess` fonctionne.

Le processus PHP doit pouvoir écrire dans `storage/`, notamment pour créer la base SQLite.

## Comptes de démonstration

Les comptes sont actifs après l'installation et réservés au développement local :

| Rôle | Adresse | Mot de passe |
|---|---|---|
| Administrateur | `admin@shopit.local` | `Admin123!` |
| Gestionnaire | `gestionnaire@shopit.local` | `Gestion123!` |
| Employé | `employe@shopit.local` | `Employe123!` |

N'utilisez pas ces identifiants en production. Les comptes créés par inscription sont inactifs jusqu'à leur activation par un administrateur.