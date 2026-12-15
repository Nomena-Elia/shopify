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

`database/schema.sql` contient le schéma complet de la version actuelle et `database/seed.sql` ses données initiales. L'installateur exécute ces deux fichiers dans l'ordre : une nouvelle installation se fait donc en une seule commande. Le fichier cible par défaut est `storage/shopify.db`; le dossier est créé automatiquement s'il n'existe pas.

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

### Tests automatisés

Les parcours critiques utilisant une base SQLite en mémoire se lancent avec :

```bash
composer test
```

## Fonctions non terminées et état

État relevé le 15 décembre 2026 à partir du code présent et des suivis des parties 1 et 2 :

- **Préférences utilisateur — absentes du code actuel.** Le suivi les indique comme terminées, mais le dépôt ne contient pas les routes `/profil/preferences`, leur contrôleur et leur vue, ni la table de préférences. Il faut rétablir cette fonction et corriger le suivi avant la démonstration.
- **Limitation des demandes de réinitialisation du mot de passe — à faire.** Les demandes ne sont pas limitées par adresse ni par période.
- **Corbeille — à terminer.** La règle de restauration des données liées est documentée; la journalisation de toutes les restaurations et suppressions définitives reste à compléter.
- **Perte de connexion — implémentée, test navigateur à faire.** Le formulaire conserve la saisie et propose un nouvel essai; les créations de clients, produits et commandes utilisent une clé de soumission pour éviter les doublons. Le scénario hors ligne n’a pas encore été vérifié dans un navigateur.
- **Relecture des parcours sur téléphone et ordinateur — à faire par le binôme.**
- **Vérifications de sécurité et démonstration finale — à terminer.** Les suivis signalent encore des tests de sécurité et des scénarios de démonstration à exécuter; le changement de statut non autorisé doit notamment être testé.

Consulter [le suivi de la partie 1](Avancement_binome_niveau3_partie1.md) et [le suivi de la partie 2](Avancement_binome_niveau3_partie2.md) pour les détails et les résultats des vérifications.

## Comptes de démonstration

Les comptes sont actifs après l'installation et réservés au développement local :

| Rôle | Adresse | Mot de passe |
|---|---|---|
| Administrateur | `admin@shopit.local` | `Admin123!` |
| Gestionnaire | `gestionnaire@shopit.local` | `Gestion123!` |
| Employé | `employe@shopit.local` | `Employe123!` |

N'utilisez pas ces identifiants en production. Les comptes créés par inscription sont inactifs jusqu'à leur activation par un administrateur.
