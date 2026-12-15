# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Indra-Ramp |
| ETU 1 (numéro étudiant du membre 1) | ETU004086 |
| Membre 2 (user git) | Nomena-Elia |
| ETU 2 (numéro étudiant du membre 2) | ETU004045 |
| Contexte choisi (gargote, papeterie, autre) | boutique |
| Nom du projet | shop it |
| Adresse du dépôt Git | https://github.com/Nomena-Elia/shopify |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** - Tableau de bord

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | En cours | … |
| 2 | Vérification de l'adresse e-mail | Terminé | 2026-12-11 |
| 3 | Journal des actions sensibles | Terminé | 2026-12-11 |
| 4 | Historique des changements de statut des commandes | À faire | … |
| 5 | Tests de sécurité de la partie 1 | À faire | … |
| 6 | Jalon de la partie 1 | À faire | … |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 2026-12-10 | ETU004045 |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 2026-12-11 | ETU004045 |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 2026-12-11 | ETU004045 |
| Page de saisie du nouveau mot de passe | [x] | 2026-12-11 | ETU004045 |
| Jeton à usage unique, invalidé après emploi | [x] | 2026-12-11 | ETU004045 |
| Message identique que le compte existe ou non | [x] | 2026-12-11 | ETU004045 |
| Limite du nombre de demandes par adresse ou par période | [ ] | … | … |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 10 minutes, pour limiter la durée d'utilisation d'un lien intercepté.
- Jeton stocké en clair ou haché, avec la raison : haché en SHA-256 ; seule la valeur envoyée dans le lien permet de retrouver son empreinte en base.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : envoi réel par SMTP via PHPMailer.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Le jeton expire apres 10 minutes afin de reduire le risque si le lien est expose.
Les anciens jetons sont invalides lors d'une nouvelle demande ou apres la reinitialisation.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 2026-12-11 | ETU004045 |
| Lien de vérification envoyé à l'inscription | [x] | 2026-12-11 | ETU004045 |
| Renvoi possible du lien | [x] | 2026-12-11 | ETU004045 |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 2026-12-11 | ETU004045 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 2026-12-11 | ETU004045 |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 2026-12-11 | ETU004045 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Une adresse non verifiee ne peut pas se connecter ni acceder aux fonctions de l'application. Apres verification, l'activation par un administrateur reste requise. Lors d'un changement d'adresse, l'ancienne reste utilisee jusqu'à confirmation de la nouvelle.
Le jeton de verification est hache en SHA-256 et expire apres 24 heures ; il n'est consomme qu'apres une confirmation explicite sur la page.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `audit_action` et `audit_log` structurées dans le schéma | [x] | 2026-12-11 | ETU004045 |
| Connexions échouées enregistrées | [x] | 2026-12-11 | ETU004045 |
| Suppressions (logiques et définitives) enregistrées | [x] | 2026-12-11 | ETU004045 |
| Changements de rôle enregistrés | [x] | 2026-12-11 | ETU004045 |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 2026-12-11 | ETU004045 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 2026-12-11 | ETU004045 |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 2026-12-11 | les deux |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Échec de connexion | Détecter les tentatives d'accès non autorisées sans enregistrer le mot de passe saisi. |
| Suppression logique ou définitive d'un client, vidage et restauration de la corbeille | Tracer les opérations susceptibles de supprimer ou modifier des données métier. |
| Changement de rôle ou de statut d'un compte | Suivre les modifications de privilèges et d'accès. |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 2026-12-15 | … |
| Enregistrement automatique à chaque changement de statut | [ ] | … | … |
| Affichage chronologique dans le détail d'une commande | [ ] | … | … |
| Transitions de statut autorisées définies et contrôlées côté serveur | [ ] | … | … |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| … | … | … |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Refuse avec un message clair |
| Jeton de réinitialisation déjà utilisé | Refusé | Refuse |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Meme message |
| Plusieurs demandes rapprochées | Limite appliquée | Pas encore de limit |
| Accès au journal avec un compte non administrateur | Refus (403) | 403 |
| Changement de statut non autorisé par un utilisateur | Refus | Pas encore teste |

**Autres tests réalisés :** 

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : https://github.com/Nomena-Elia/shopify/commit/de9f6aabc52d6e067a2349b744f4eb3b92997330**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Étape 1 | Copilot | Remplacer le code OTP par un lien à jeton et adapter la base | Vérifications PHP, Twig et SQLite (expiration, usage unique, migration) | Le code reste à relire et à expliquer par les deux membres |
| Étape 2 | Copilot | Ajouter la vérification d'adresse e-mail à l'inscription et au changement d'adresse | Lint PHP, rendu Twig et tests SQLite des jetons/migrations | Le code reste à relire et à expliquer par les deux membres |
| Étape 3 | Copilot | Structurer les tables d'audit, enregistrer les actions sensibles et ajouter le journal administrateur | exécution SQLite du schéma, tests d'écriture, filtres, pagination et migration | Le code reste à relire et à expliquer par les deux membres |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | 4h | 3h30 | 30min | Historique de statut de commande |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
