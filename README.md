# Training School API

API REST Laravel pour la gestion d'une école de formation : formateurs, étudiants, cours et inscriptions.
Authentification Sanctum, documentation Swagger, génération de description de cours par IA (Gemini) et webhook de paiement signé (HMAC-SHA256).

## Installation (5 étapes)

```bash
# 1. Dépendances
composer install

# 2. Environnement
cp .env.example .env && php artisan key:generate

# 3. Base de données (SQLite) + données de test
touch database/database.sqlite && php artisan migrate:fresh --seed

# 4. Documentation Swagger
php artisan l5-swagger:generate

# 5. Lancer le serveur
php artisan serve
```

- API : http://127.0.0.1:8000/api
- Swagger UI : http://127.0.0.1:8000/api/documentation
- Compte de test : `test@example.com` / `password`

Prérequis : PHP 8.2+, Composer, extension `sqlite3`.

## Configuration (.env)

| Variable | Rôle |
|---|---|
| `WEBHOOK_SECRET` | Clé de signature du webhook de paiement |
| `GEMINI_API_KEY` | Clé API Gemini (sans clé, la génération IA répond 503) |
| `GEMINI_MODEL` | Modèle utilisé (défaut : `gemini-2.5-flash`) |

## Format des réponses

```json
{ "success": true, "data": {}, "message": "OK" }
```

Les listes ajoutent `meta` : `current_page`, `per_page`, `total`, `last_page`.
Codes utilisés : 200, 201, 204, 401, 404, 409, 422, 503.

## Endpoints principaux

| Ressource | Routes |
|---|---|
| Auth | `POST /auth/register`, `POST /auth/login`, `POST /auth/logout` |
| Formateurs | `/instructors` (CRUD) |
| Étudiants | `/students` (CRUD) |
| Cours | `/courses` (CRUD), `POST /courses/{id}/generate-description` |
| Inscriptions | `/enrollments` (CRUD) |
| Webhook | `POST /webhooks/payment` (sans token, signature obligatoire) |

Pagination et filtres : `?page=`, `?per_page=`, `?sort=`, `?order=`, `?search=`, et des filtres propres à chaque ressource (voir Swagger).
Un formateur, un étudiant ou un cours liés à des données actives ne peut pas être supprimé (409).

## Webhook de paiement

Header `X-Signature` = HMAC-SHA256 hexadécimal du **corps brut** de la requête, avec `WEBHOOK_SECRET`.

```bash
BODY='{"enrollment_id":2,"event":"payment.succeeded"}'
SIG=$(printf '%s' "$BODY" | openssl dgst -sha256 -hmac "whsec_test_123" | awk '{print $NF}')
curl -X POST http://127.0.0.1:8000/api/webhooks/payment \
  -H "Content-Type: application/json" -H "X-Signature: $SIG" --data-binary "$BODY"
```

Signature absente ou invalide : 401. Succès : l'inscription passe à `payment_status=paid` et `status=active`.

## Tests Postman

Importer `postman/TrainingSchool.postman_collection.json` et `postman/TrainingSchool.postman_environment.json`,
choisir l'environnement « Training School - Local », puis lancer le Runner (le token est rempli automatiquement après le login).

En ligne de commande : `npx newman run postman/TrainingSchool.postman_collection.json -e postman/TrainingSchool.postman_environment.json`
