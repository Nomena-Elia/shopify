# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Nomena-Elia |
| ETU 1 (numéro étudiant du membre 1) | ETU004045 |
| Membre 2 (user git) | Indra-Ramp |
| ETU 2 (numéro étudiant du membre 2) | ETU004086 |
| Contexte choisi (gargote, papeterie, autre) | shop|
| Nom du projet | shop it |
| Adresse du dépôt Git | https://github.com/Nomena-Elia/shopify |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** 
- Deconnexion [corrige]
- Les clients [corrige]
- Recreation de la base sqlite [corrige]
- README [corrige]

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Termine | 2026-12-08 |
| 2 | Commandes et lignes de commande | Termine | 2026-12-08 |
| 3 | Tri, recherche et filtres | Termine | 2026-12-08 |
| 4 | Formulaires complets | Termine | 2026-12-08 |
| 5 | Suppression logique et suppression définitive | Termine | 2026-12-11 |
| 6 | Tableau de bord | Termine | 2026-12-11 |
| 7 | Profil et paramètres | Termine | 2026-12-11 |
| 8 | Navigation et retours à l'utilisateur | Termine | 2026-12-11 |
| 9 | Design finalisé | À faire | … |
| 10 | Jalon final et démonstration | À faire | … |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 2026-12-08 | ETU004086 |
| Liste des produits avec leur catégorie | [x] | 2026-12-08 | ETU004086 |
| Détail d'un produit | [x] | 2026-12-08 | 2026-12-08 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 2026-12-08 | ETU004086 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 2026-12-08 | ETU004086 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

Les cles etrangeres relient chaque commande a son client et ses lignes aux produits, evitant les references invalides. Les prix sont valides comme positifs et copies dans les commandes pour preserver leur historique. Le stock n’est pas encore gere dans le schema.

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 2026-12-08 | ETU004086 |
| Création d'une commande avec plusieurs lignes | [x] | 2026-12-08 | ETU004086 |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 2026-12-08 | ETU004045 |
| Total de la commande recalculé à chaque modification des lignes | [x] | 2026-12-08 | ETU004086 |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x] | 2026-12-08 | ETU004086 |
| Liste et détail d'une commande avec le client et les lignes | [x] | 2026-12-08 | ETU004086 |
| Un utilisateur ne modifie que ses propres commandes | [x] | 2026-12-08 | ETU004086 |
| Annulation d'une commande par le gestionnaire | [x] | 2026-12-08 | ETU004086 |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total est la somme des prix unitaires multipliés par les quantités de chaque ligne.  
Le prix unitaire est copié dans la commande au moment de sa création.  
Ainsi, une modification ultérieure du prix du produit ne change pas le total des anciennes commandes.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Un utilisateur tente de modifier la commande d’un autre : l’acces est refuse avec une erreur 403. Le gestionnaire peut modifier les commandes de tous les utilisateurs.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 2026-12-08 | ETU004045 & ETU004086 |
| Recherche textuelle avec délai de déclenchement | [x] | 2026-12-08 | ETU003045 & ETU004086 |
| Filtres (statut, date, catégorie) | [x] | 2026-12-08 | ETU004045 & ETU004086 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 2026-12-08 | ETU004045 |
| Message clair quand aucun résultat ne correspond | [x] | 2026-12-08 | ETU004045 & ETU004086 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

Le formulaire envoie les critères dans l’URL avec la méthode GET.  
Le contrôleur les valide et les transmet au modèle.  
`buildCriteria()` prépare les conditions et paramètres SQL, puis `paginateQuery()` applique le tri et la pagination.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** 



---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [ ] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Validation principale | Erreur affichée |
|---|---|---|
| Client | Nom, prénom et e-mail valides et uniques | Champ obligatoire ou e-mail invalide/déjà utilisé |
| Produit | Nom, prix positif ou nul et image valide | Nom, prix ou image invalide |
| Commande | Client, date, produit et quantité valides | Client, date ou ligne de commande invalide |
| Inscription | E-mail valide, mot de passe d’au moins 4 caractères et confirmation identique | E-mail ou mot de passe invalide |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

Les clients et les produits sont d’abord supprimés logiquement afin de conserver les références et l’historique. La suppression définitive d’un client lié à une commande est bloquée. Celle d’un produit lié à une ligne de commande est également bloquée, afin de préserver les articles et les prix enregistrés dans les commandes. Pour un produit sans commande, ses associations de catégories et son historique de prix sont supprimés dans une transaction ; ses mouvements de stock suivent la règle de cascade de la clé étrangère. Lorsqu’une commande est supprimée, ses lignes sont supprimées explicitement dans la même transaction et son historique de statuts est supprimé par cascade.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [x] | 2026-12-08 | ETU004045 |
| Chiffre d'affaires | [x] | 2026-12-08 | ETU004045 |
| Commandes en attente | [x] | 2026-12-08 | ETU004045 |
| Choix de la période | [x] | 2026-12-08 | ETU004045 |
| Graphique d'évolution adapté à la donnée | [ ] | … | … |
| Totaux identiques à ceux des listes | [x] | 2026-12-08 | ETU004045 |

**Type de graphique choisi et justification :** Histogramme journalier, avec les jours positionnés selon l'écart réel entre les dates; les jours sans commande restent à zéro.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT COUNT(*) AS order_count,
       COALESCE(SUM(
           (SELECT COALESCE(SUM(cd.quantite * cd.prix), 0)
            FROM commande_details cd
            WHERE cd.commande_id = c.id)
       ), 0) AS revenue,
       COALESCE(SUM(CASE WHEN s.code = 'draft' THEN 1 ELSE 0 END), 0) AS pending_count
FROM commande c
LEFT JOIN statut s ON s.id = c.statut_id
WHERE c.date_commande = :date;
```

**Requête SQL du graphique d'évolution :**

```sql
SELECT date_commande AS date, COUNT(*) AS order_count
FROM commande
WHERE date_commande BETWEEN :date1 AND :date2
GROUP BY date_commande
ORDER BY date_commande ASC;
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** …

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [x] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après chaque action
- [x] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [x] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Mise en œuvre :** les URLs de liste et leurs filtres sont conservés dans l'onglet pour les liens de retour ; les formulaires affichent un indicateur accessible pendant l'envoi ; les listes vides proposent une consigne et une action. Tracy est forcé en mode production : les détails techniques restent dans les journaux et ne sont pas rendus dans le navigateur.

**Vérification :** revue du code et des vues. Le parcours navigateur n'a pas été exécuté manuellement.

---

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [x] S'inscrire, puis se connecter
- [x] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [x] Créer une commande de deux lignes pour ce client
- [x] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [x] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [x] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : https://github.com/Nomena-Elia/shopify/commit/45473b10d453d20625cffc694a8fac5840beac0e**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1 | Github copilot | Design des pages, generation des modeles, generation de quelques requetes SQL, generation de quelques methodes du controller | Test des requetes dans le terminal d'abord puis test des fonctions | Le nom des colonnes dans les requetes |
| 6 | Google gemini | Expliquer ce que fait cette fonction... | | |
| 1 | Google gemini | Demande d'evaluation de notre conception de base de donnees initiale, demande d'idee d'amelioration | Google gemini | | |
| 1 | Github copilot | Generation du code js pour le sidebar, commande-form, showPassword | | |


**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Lors de la verification de la conception, l'IA a mis user_id dans la table commande au lieu de client_id.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

- 

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | 4h | 4h | 0h | Design |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) |  |
| Membre 2 (ETU 2) |  |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** 
- routes: Protection des routes cote serveur
- donnees envoyees
- acces a la base

**Points à reprendre avec l'enseignant :** …
