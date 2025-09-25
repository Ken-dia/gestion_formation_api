# API REST - Système de Gestion de Cours de Formation

## 📋 Description

Cette API REST permet de gérer un système de formation avec des utilisateurs (étudiants, formateurs, administrateurs), des cours, des chapitres, des inscriptions et le suivi de progression.

## 🚀 Installation et Configuration

### Prérequis
- PHP 8.2+
- Composer
- SQLite (déjà configuré)

### Installation
```bash
# Cloner le projet
git clone https://github.com/Ken-dia/gestion_formation_api.git
cd gestion_formation_api

# Installer les dépendances
composer install

# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate

# Exécuter les migrations et seeders
php artisan migrate --seed

# Démarrer le serveur de développement
php artisan serve
```

L'API sera accessible sur `http://localhost:8000`

## 🔐 Authentification

L'API utilise Laravel Sanctum pour l'authentification par token Bearer.

### Comptes de test créés automatiquement :
- **Admin** : `admin@example.com` / `password`
- **Formateur 1** : `jean.dupont@example.com` / `password`
- **Formateur 2** : `marie.martin@example.com` / `password`
- **Étudiants** : `pierre.durand@example.com`, `sophie.leroy@example.com`, etc. / `password`

## 📚 Endpoints de l'API

### 🔑 Authentification

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| POST | `/api/auth/register` | Inscription d'un utilisateur |
| POST | `/api/auth/login` | Connexion |
| POST | `/api/auth/logout` | Déconnexion |
| GET | `/api/auth/me` | Informations utilisateur connecté |

### 👥 Utilisateurs

| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| GET | `/api/users` | Liste des utilisateurs | ✅ |
| GET | `/api/users/{id}` | Détails d'un utilisateur | ✅ |
| POST | `/api/users` | Créer un utilisateur | ✅ |
| PUT | `/api/users/{id}` | Modifier un utilisateur | ✅ |
| DELETE | `/api/users/{id}` | Supprimer un utilisateur | ✅ |
| GET | `/api/users/{id}/enrollments` | Inscriptions d'un utilisateur | ✅ |
| GET | `/api/users/{id}/progress` | Progression d'un utilisateur | ✅ |

### 📖 Cours

| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| GET | `/api/courses` | Liste des cours | ❌ |
| GET | `/api/courses/{id}` | Détails d'un cours | ❌ |
| POST | `/api/courses` | Créer un cours | ✅ |
| PUT | `/api/courses/{id}` | Modifier un cours | ✅ |
| DELETE | `/api/courses/{id}` | Supprimer un cours | ✅ |

### 📑 Chapitres

| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| GET | `/api/courses/{course_id}/chapters` | Chapitres d'un cours | ✅ |
| POST | `/api/courses/{course_id}/chapters` | Ajouter un chapitre | ✅ |
| GET | `/api/chapters/{id}` | Détails d'un chapitre | ✅ |
| PUT | `/api/chapters/{id}` | Modifier un chapitre | ✅ |
| DELETE | `/api/chapters/{id}` | Supprimer un chapitre | ✅ |

### 📝 Inscriptions

| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| POST | `/api/courses/{course_id}/enroll` | Inscrire un étudiant | ✅ |
| DELETE | `/api/enrollments/{id}` | Annuler une inscription | ✅ |
| PUT | `/api/enrollments/{id}/status` | Modifier le statut | ✅ |
| GET | `/api/users/{user_id}/enrollments` | Inscriptions d'un utilisateur | ✅ |
| GET | `/api/courses/{course_id}/enrollments` | Inscriptions d'un cours | ✅ |

### 📊 Progression

| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| POST | `/api/courses/{course_id}/chapters/{chapter_id}/complete` | Marquer comme complété | ✅ |
| POST | `/api/courses/{course_id}/chapters/{chapter_id}/reset` | Réinitialiser la progression | ✅ |
| GET | `/api/users/{user_id}/progress` | Progression d'un utilisateur | ✅ |
| GET | `/api/courses/{course_id}/progress` | Progression d'un cours | ✅ |

## 📋 Exemples d'utilisation

### 1. Connexion
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password"
  }'
```

### 2. Créer un cours
```bash
curl -X POST http://localhost:8000/api/courses \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "title": "Nouveau Cours",
    "description": "Description du cours",
    "category": "Programmation",
    "teacher_id": "TEACHER_UUID",
    "start_date": "2024-01-15",
    "end_date": "2024-02-15"
  }'
```

### 3. Inscrire un étudiant
```bash
curl -X POST http://localhost:8000/api/courses/COURSE_UUID/enroll \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "user_id": "STUDENT_UUID"
  }'
```

### 4. Marquer un chapitre comme complété
```bash
curl -X POST http://localhost:8000/api/courses/COURSE_UUID/chapters/CHAPTER_UUID/complete \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "user_id": "STUDENT_UUID"
  }'
```

## 🧪 Test avec Postman

1. Importer le fichier `Gestion_Formation_API.postman_collection.json`
2. Configurer les variables d'environnement :
   - `base_url` : `http://localhost:8000`
3. Exécuter la requête "Login User" pour obtenir le token
4. Le token sera automatiquement sauvegardé dans `auth_token`
5. Tester les autres endpoints

## 🗄️ Structure de la Base de Données

### Tables principales :
- **users** : Utilisateurs (admin, teacher, student)
- **courses** : Cours de formation
- **chapters** : Chapitres des cours
- **enrollments** : Inscriptions des étudiants
- **progress** : Progression des étudiants par chapitre

### Toutes les clés primaires utilisent des UUID pour une meilleure sécurité.

## 📊 Données de Test

Le seeder crée automatiquement :
- 1 administrateur
- 2 formateurs
- 5 étudiants
- 3 cours avec 3 chapitres chacun
- Inscriptions automatiques des étudiants

## 🔧 Fonctionnalités Avancées

- **Filtrage** : Les listes supportent des filtres (rôle, catégorie, recherche)
- **Pagination** : Toutes les listes sont paginées
- **Relations** : Chargement optimisé des relations avec Eloquent
- **Validation** : Validation complète des données d'entrée
- **Sécurité** : Authentification par token, vérification des rôles
- **UUID** : Utilisation d'UUID pour toutes les clés primaires

## 🚨 Codes de Réponse HTTP

- **200** : Succès
- **201** : Créé avec succès
- **401** : Non authentifié
- **403** : Non autorisé
- **404** : Ressource non trouvée
- **422** : Erreur de validation
- **409** : Conflit (ex: inscription déjà existante)

## 🛠️ Développement

### Commandes utiles :
```bash
# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Voir les routes
php artisan route:list

# Générer un nouveau contrôleur
php artisan make:controller Api/NewController --api

# Générer un nouveau modèle avec migration
php artisan make:model NewModel -m
```

### Structure du projet :
```
app/
├── Http/
│   ├── Controllers/Api/     # Contrôleurs API
│   └── Resources/           # Resources pour formater les réponses JSON
├── Models/                  # Modèles Eloquent
database/
├── migrations/              # Migrations de base de données
└── seeders/                 # Seeders pour les données de test
routes/
└── api.php                  # Routes API
```

## 📞 Support

Pour toute question ou problème, consultez la documentation Laravel ou créez une issue dans le repository du projet.
