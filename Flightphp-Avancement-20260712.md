# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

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

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Termine | 2026-12-07 |
| 2 | Environnement installé | Termine | 2026-12-07 |
| 3 | Premier « Hello » avec Flight | Termine | 2026-12-07 |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | Bloque |
| 5 | Modèle de données et base SQLite | En cours | … |
| 6 | Première entité de bout en bout (clients) | Termine | 2026-12-08 |
| 7 | Authentification et rôles | Termine | 2026-12-08 |
| 8 | Maquettes et retours visuels | En cours | … |
| 9 | Jalon de fin de séance | En cours | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.4.27)
- [x] Composer installé (version : 2.9.5)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** 
- Activation de l'extension pdo_sqlite et sqlite3

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

- Le navigateur envoie une requete (Saisie d'URL, bouton, formulaire...) qui est associee a une URL et une methode
- Le framework intercepte la requete, analyse la methode et l'URL, et la passe au controller qui correspond a cette methode et URL
- Le controller fait le traitement et renvoie la reponse au navigateur

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [ ] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| … | … | … | … | … |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en securite? | Il ne faut pas juste stocker le mot de passe en clair. Il y a plusieurs options entre hash, cryptographie, ... | https://jream.com/fr/learn/ingenierie-backend-3/authentication/intro |
| Session ou jeton: Quelle est la difference? | La session est stockee dans le serveur, alors qu'un JWT est envoye par le client. Avec la session, le client ne connait que SESSIONID, mais les metadonnees sont dans le serveur. Avec le JWT, c'est le client qui encode les informations dans un token puis l'envoie au serveur pour etre verifie. | https://jream.com/fr/learn/ingenierie-backend-3/authentication/intro |
| Autorisation et authentification | Autorisation verifie l'identite d'un utilisateur (mot de passe, biometrie...). L'authentification verifie ce que cet utilisateur est autorise a faire | https://www.okta.com/fr-fr/identity-101/authentication-vs-authorization/ |
| Ou verifier les droits | Au niveau des routes (Est-ce que cet utilisateur effectuer cette requete?), et au niveau des donnees (Est-ce que cet utilisateur peut consulter les messages de l'user avec id 42?) | https://webap.fr/droits-utilisateurs-d-une-application-web/ |
| Que designe une route? Comment traiter une adresse inexistante? | Une route associe une URL et une methode a une action precise (Afficher une page, executer une fonctionnalite). Pour une adresse inexistante, il faut rediriger vers une page d'erreur 404 personnalisee | https://gist.github.com/bizouarn/dd1cd753cf550a028f99531f7a517288, https://developer.mozilla.org/fr/docs/Web/HTTP/Reference/Status/404 |
| Pagination client ou serveur? | Pagination cote serveur. Avec la pagination cote client, on recoit d'abord toutes les donnees avant de les manipuler pour n'afficher qu'une seule partie. S'il y en a beaucoup, la RAM sature. Avec la pagination cote serveur, on envoie les parametres necessaires au serveur et on ne recoit que les donnees necessaires | https://www.reddit.com/r/reactjs/comments/suw21a/what_is_the_difference_between_client_side/?tl=fr |
| Comment trier et filter sans tout charger? |  |  |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 2026-12-08 | ETU004045 |
| Pagination | [x] | 2026-12-08 | ETU004045 |
| Détail | [x] | 2026-12-08 | ETU004045 |
| Page 404 pour un identifiant inexistant | [x] | 2026-12-08 | ETU004045 |
| Formulaire de création avec validation côté serveur | [x] | 2026-12-08 | ETU004045 |
| Modification | [x] | 2026-12-08 | ETU004045 |
| Suppression avec confirmation | [x] | 2026-12-08 | ETU004045 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 2026-12-07 | ETU004045 |
| Connexion avec mot de passe haché | [x] | 2026-12-07 | ETU004045 |
| Déconnexion | [x] | 2026-12-08 | ETU004045 |
| Protection des pages selon le rôle | [x] | 2026-12-08 | ETU004045 |
| Contrôle des droits sur chaque route | [x] | 2026-12-07 | ETU004045 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-07 | 4h | 4h | 0h | Maquette interface, schema visuel de la base |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | conception, gestion des clients, espace gestionnaire |
| Membre 2 | conception, creation des modeles, authentification, methode pour les listes, espace admin et employe |

---

## Bilan du binôme

**Points réussis :** 1, 2, 3, 6, 7, 9

**Difficultés principales du projet :** 

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** 
- routes
- acces a la base
- donnees envoyees 

**Points à reprendre avec l'enseignant :** 
- La repartition des taches entre controller et services
