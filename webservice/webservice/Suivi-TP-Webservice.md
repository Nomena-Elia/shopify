# Suivi — TP Webservices REST avec versions

**Binôme** : ETU004086 et ETU004045
**Classe / promotion** : P18 B
**Dépôt Git** : https://github.com/Nomena-Elia/shopify

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | Termine | 5 | |
| 1 | Isoler le modèle | Termine | 0 | |
| 2 | Première route API v1 | Termine | 10 | 6a0e128 |
| 3 | Codes HTTP et erreurs JSON | Termine | 10 | 4eefd93 |
| 4 | POST, PUT, DELETE | Termine | 10 | 2ae6be5 |
| 5 | Validation et format d'erreur v1 | Termine | 10 | 81c5e9c |
| 6 | Pourquoi versionner (exercice) | À faire | | |
| 7 | Version 2 | À faire | | |
| 8 | Dépréciation de la v1 | À faire | | |
| 9 | Documentation | À faire | | |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
curl -i http://localhost:8000/api/v1/commandes

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:31:28 GMT
Connection: close
X-Powered-By: PHP/8.4.28
Set-Cookie: PHPSESSID=72dcac2179c5513e1da15481a3ad62a8; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

```

### Partie 3 — 404 JSON

```
curl -i http://localhost:8000/api/v1/commandes/99999

HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:32:48 GMT
Connection: close
X-Powered-By: PHP/8.4.28
Set-Cookie: PHPSESSID=52738b4e21003d589bc754a9b62b261d; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"erreur":"Commande avec id 99999 introuvable."}

curl -i http://localhost:8000/api/v1/inconnu

HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:33:29 GMT
Connection: close
X-Powered-By: PHP/8.4.28
Set-Cookie: PHPSESSID=5d23abf17fab61b3ebabb60ce740b2ce; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"erreur":"Route introuvable"}
```

### Partie 4 — POST / PUT / DELETE

```
curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"client_id":1,"date_commande":"2026-12-15"}' (201)

curl -i -X PUT http://localhost:8000/api/v1/commandes/105 \
  -H "Content-Type: application/json" \
  -d '{"client_id":2,"date_commande":"2026-12-16", "statut_id":2}' (200)

curl -i -X DELETE http://localhost:8000/api/v1/commandes/105 (204)
```

### Partie 5 — Validation (400)

```
curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" -d '{"client":"","date_commande":"aa"}'

{"erreur":"client_id : S\u00e9lectionnez un client valide.; date_commande : Saisissez une date valide.; "}
```

### Partie 7 — Liste v2 avec pagination et filtre

```
(commande + réponse)
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | compatible | Parce qu'on aoute un champ email|
| 2 | Renommer `date_cmd` en `date_commande` | Cassant | parce que le champ qu'on a renommer peut causer des probleme dans les comptes |
| 3 | Passer `montant` à un objet `{valeur, devise}` | cassant | c'est comme renommer un champ |
| 4 | Ajouter le paramètre facultatif `?statut=` | compatible | parce qu'on ajoute juste une parametre facultatif |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | cassant | parce que le chemin change lors de l'appel de ce dernier |
| 6 | Renvoyer 404 au lieu d'une liste vide | compatible | ce sera juste une redirection |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

…

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

…

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

…

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | | |
| Un élément | | |
| Élément inexistant (404) | | |
| Création | | |
| Validation (400) | | |
| Suppression | | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| | | |
| | | |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| | | | | |
| | | | | |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| | | |
| | | |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…


