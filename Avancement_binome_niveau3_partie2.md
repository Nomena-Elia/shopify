# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Indra-Ramp |
| ETU 1 (numéro étudiant du membre 1) | ETU004086 |
| Membre 2 (nom, prénom) | Nomena-Elia |
| ETU 2 (numéro étudiant du membre 2) | ETU004045 |
| Contexte choisi (gargote, papeterie, autre) | shop |
| Nom du projet | shop it |
| Adresse du dépôt Git | https://github.com/Nomena-Elia/shopify |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [ ] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [ ] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | À faire | … |
| 2 | Alertes du tableau de bord | À faire | … |
| 3 | Préférences de l'utilisateur | À faire | … |
| 4 | Gestion de la perte de connexion | À faire | … |
| 5 | Contrôle qualité final | À faire | … |
| 6 | Jalon final du niveau 3 et démonstration | À faire | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] | 2026-12-11 | ETU004086 |
| Restauration d'un élément | [x] | 2026-12-11 | ETU004086 |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 2026-12-11 | ETU004086 |
| Restauration et suppression définitive écrites dans le journal | [ ] | … | … |
| Règle appliquée aux données liées lors d'une restauration | [ ] | … | … |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

La restauration porte uniquement sur l’élément placé dans la corbeille. Restaurer un client ne restaure pas ses commandes : la suppression du client est logique et ne supprime pas les commandes, qui conservent leur lien avec lui. De même, restaurer un produit ne modifie pas les lignes de commande. Les données liées restent intactes pendant la mise en corbeille.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Oui, après 30 jours, pour supprimer les éléments oubliés et limiter l’accumulation de données. La purge ne supprime que les clients et produits qui ne sont liés à aucune commande, afin de préserver l’historique et les données nécessaires aux commandes existantes.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Aseuil déflerte de stock bas, avec un ini | [x] | 2026-12-11 | ETU004086 |
| Alerte de commandes en retard | [x] | 2026-12-11 | ETU004086 |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 2026-12-11 | ETU004086 |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 2026-12-11 | ETU004086 |
| Calcul des alertes réalisé côté base de données | [x] | 2026-12-11 | ETU004086 |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : Valeur fixe
- Critère d'une commande en retard : …

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT COUNT(*)
FROM produit p
WHERE p.deleted_at IS NULL
  AND COALESCE(
      (SELECT SUM(CASE WHEN ms.type = 'entree' THEN ms.quantite ELSE -ms.quantite END)
       FROM mouvement_stock ms
       WHERE ms.produit_id = p.id),
      0
  ) <= :seuil;
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 2026-12-15 | LES DEUX |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 2026-12-15 | LES DEUX |
| Activation et désactivation des notifications | [x] | 2026-12-15 | ETU004045 |
| Préférences enregistrées côté serveur | [x] | 2026-12-15 | ETU004086 |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 2026-12-15 | ETU004045 |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Les textes traduits sont regroupés dans un tableau PHP associatif français/anglais, défini dans `app/config/bootstrap.php`. Cette organisation centralise les libellés communs et permet de les sélectionner selon la langue enregistrée dans les préférences de l’utilisateur.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 2026-12-15 | ETU004086 |
| Saisie du formulaire conservée après l'échec | [x] | 2026-12-15 | ETU004045 |
| Bouton pour réessayer | [x] | 2026-12-15 | ETU004086 |
| Détection de l'état en ligne ou hors ligne | [x] | 2026-12-15 | … |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 2026-12-15 | … |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Test navigateur à effectuer : ouvrir les outils de développement, activer le mode hors ligne, envoyer un formulaire, vérifier que la saisie reste affichée et que le message d’erreur apparaît, puis rétablir le réseau et cliquer sur « Réessayer ». Résultat à ce jour : ce scénario n’a pas encore été exécuté dans un navigateur. Les syntaxes JavaScript et PHP ont été vérifiées, mais cela ne remplace pas ce test manuel.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

La première requête peut être enregistrée par le serveur alors que sa réponse se perd à cause du réseau.<br>
Si l’utilisateur renvoie le formulaire sans contrôle, le serveur peut créer une deuxième fois le même élément.<br>
Une clé unique est enregistrée avec la création; le serveur reconnaît cette clé au nouvel essai et réutilise le résultat existant.

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [x] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** 
Les préférences de langue et de notifications sont cochées dans le tableau, mais leurs routes, leur contrôleur, leur vue et leur table ne sont pas présents dans le code actuel; cette fonction doit être rétablie ou les cases corrigées. Les demandes de réinitialisation du mot de passe ne sont pas limitées. La perte de connexion, les parcours sur téléphone et ordinateur et plusieurs contrôles de sécurité n'ont pas encore été testés manuellement; la journalisation de toutes les opérations de corbeille reste également à compléter.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une commande et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [x] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : https://github.com/Nomena-Elia/shopify/commit/6c647e70ac15d8490cf61492c7ab4b9459997049**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | 4h | 3h30 | 0h30 | … |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Journal |
| Membre 2 (ETU 2) | Corbeille |

---

## Bilan final du projet

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** …

**Points à reprendre avec l'enseignant :** …
