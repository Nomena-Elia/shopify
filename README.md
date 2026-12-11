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

La clé `app_url` de cette configuration doit contenir l'URL publique de l'application (par exemple `http://localhost:8000` en développement). Elle sert à construire les liens de réinitialisation et de vérification d'adresse e-mail.

Créez ensuite la base et chargez les données de démonstration :

```bash
php database/install.php
```

L'installateur applique `database/schema.sql`, puis `database/seed.sql`. Le fichier cible par défaut est `storage/shopify.db`; le dossier est créé automatiquement s'il n'existe pas. Pour une base existante avec l'ancien système OTP, sauvegardez-la puis appliquez les migrations ci-dessous dans l'ordre :

```bash
sqlite3 storage/shopify.db < database/migrations/20261211_add_client_deleted_by.sql
sqlite3 storage/shopify.db < database/migrations/20261211_add_commande_statut_user.sql
sqlite3 storage/shopify.db < database/migrations/20261211_add_product_trash.sql
sqlite3 storage/shopify.db < database/migrations/20261211_convert_otp_to_reset_tokens.sql
sqlite3 storage/shopify.db < database/migrations/20261211_add_email_verification.sql
sqlite3 storage/shopify.db < database/migrations/20261211_add_audit_log.sql
```

Les comptes déjà présents sont considérés comme vérifiés par la deuxième migration afin de préserver leur accès. La troisième migration enrichit les tables `audit_action` et `audit_log` et conserve les entrées de journal déjà présentes.

Par sécurité, l'installateur refuse de remplacer une base existante. Pour réinitialiser une base après l'avoir sauvegardée, utilisez :

```bash
php database/install.php --force
```

Vous pouvez aussi fournir un autre chemin :

```bash
php database/install.php --database=storage/dev.db
```

`--force` remplace définitivement le fichier indiqué. Faites une sauvegarde avant de l'utiliser.

### Corbeille des clients

La tâche de purge supprime les clients de la corbeille depuis plus de 30 jours qui ne sont liés à aucune commande. Pour l'exécuter chaque jour à 03 h, ajoutez une entrée cron en remplaçant le chemin du projet :

```cron
0 3 * * * cd /chemin/vers/shopify && /usr/bin/php database/purge_client_trash.php
```

La même fréquence peut être utilisée pour purger les produits conservés depuis plus de 30 jours. Les produits encore liés à une commande sont préservés :

```cron
0 3 * * * cd /chemin/vers/shopify && /usr/bin/php database/purge_product_trash.php
```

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
