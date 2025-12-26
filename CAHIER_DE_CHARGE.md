# Cahier de Charge - Agrivision Academy

## Plateforme E-Learning Laravel/Vue.js

---

## 1. Introduction et Vue d'ensemble

### 1.1 Description du projet
Agrivision Academy est une plateforme e-learning complète développée avec Laravel 11 et Vue.js 3, permettant aux utilisateurs de suivre des formations en ligne. La plateforme supporte trois types d'utilisateurs : apprenants, formateurs et administrateurs.

### 1.2 Objectifs fonctionnels
- **Pour les apprenants** : Accès à un catalogue de formations, suivi de progression, passage de quiz, obtention de certificats
- **Pour les formateurs** : Création et gestion de contenu pédagogique (cours, modules, leçons, quiz)
- **Pour les administrateurs** : Gestion des utilisateurs, validation du contenu, supervision de la plateforme

### 1.3 Technologies utilisées
- **Backend** : Laravel 11, PHP 8.2+
- **Frontend** : Vue.js 3, Inertia.js, Tailwind CSS
- **Base de données** : MySQL 8.0+
- **Authentification** : Laravel Sanctum, Spatie Laravel Permission
- **Paiements** : Intégration Moov, MTN, Celtiis
- **Autres** : DomPDF (certificats), Video.js (lecteur vidéo), Chart.js (statistiques)

### 1.4 Prérequis système
- PHP 8.2 ou supérieur
- Node.js 18+ et npm
- Composer
- MySQL 8.0+
- Serveur web (Apache/Nginx) avec mod_rewrite

---

## 2. Architecture Technique

### 2.1 Architecture générale
- Architecture MVC (Model-View-Controller)
- Séparation frontend/backend via Inertia.js
- API REST pour les fonctionnalités asynchrones
- Système de rôles et permissions avec Spatie Laravel Permission

### 2.2 Structure des dossiers
```
├── app/                    # Code applicatif Laravel
│   ├── Http/Controllers/   # Contrôleurs
│   ├── Models/            # Modèles Eloquent
│   ├── Notifications/     # Classes de notifications
│   └── Middleware/        # Middleware personnalisés
├── resources/             # Ressources frontend
│   ├── js/Pages/          # Composants Vue.js
│   ├── css/              # Styles personnalisés
│   └── views/            # Templates Blade
├── routes/                # Définition des routes
├── database/              # Migrations et seeders
├── scripts/               # Scripts utilitaires PHP
└── config/                # Fichiers de configuration
```

### 2.3 Dépendances principales
**Composer (PHP) :**
- laravel/framework: ^11.31
- inertiajs/inertia-laravel: ^2.0
- spatie/laravel-permission: 6.3
- barryvdh/laravel-dompdf: ^3.1
- laravel/sanctum: ^4.2

**NPM (JavaScript) :**
- vue: ^3.5.13
- @inertiajs/vue3: ^2.0.8
- tailwindcss: ^3.4.17
- video.js: ^8.22.0
- chart.js: ^4.5.1

---

## 3. Installation et Configuration

### 3.1 Installation de base
```bash
# Cloner le repository
git clone <repository-url>
cd agrivision-academy-main

# Installer les dépendances PHP
composer install

# Installer les dépendances JavaScript
npm install

# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

### 3.2 Configuration de la base de données
1. Créer une base de données MySQL
2. Modifier le fichier `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agrivision_academy
DB_USERNAME=votre_username
DB_PASSWORD=votre_password
```

3. Exécuter les migrations :
```bash
php artisan migrate
php artisan db:seed
```

### 3.3 Configuration des rôles et permissions
```bash
# Créer les rôles de base
php artisan tinker
>>> Spatie\Permission\Models\Role::create(['name' => 'Administrateur']);
>>> Spatie\Permission\Models\Role::create(['name' => 'Formateur']);
>>> Spatie\Permission\Models\Role::create(['name' => 'Apprenant']);
```

### 3.4 Scripts d'initialisation
Plusieurs scripts PHP sont disponibles dans le dossier `/scripts/` pour faciliter la configuration :
- `assign_admin_role.php` : Assigner le rôle administrateur
- `create_sample_historique.php` : Créer des données de test
- `create_sample_quizzes.php` : Créer des quiz d'exemple

---

## 4. Rôles Utilisateurs et Permissions

### 4.1 Administrateur
**Permissions :**
- Gestion complète des utilisateurs (CRUD)
- Validation et rejet des demandes de formateurs
- Gestion des cours (approbation, rejet)
- Accès aux statistiques globales
- Téléchargement des CV des formateurs

**Routes principales :**
- `/dashboard-admin` : Dashboard administrateur
- `/admin/*` : Gestion des cours et utilisateurs

### 4.2 Formateur
**Permissions :**
- Création et gestion de cours
- Gestion des modules et leçons
- Création de quiz
- Consultation des statistiques de ses cours

**Routes principales :**
- `/dashboard-trainer` : Dashboard formateur
- `/cours/*` : Gestion du contenu
- `/admin/quizzes/*` : Gestion des quiz

### 4.3 Apprenant
**Permissions :**
- Inscription aux cours
- Accès aux leçons et quiz
- Suivi de progression personnelle
- Téléchargement de certificats

**Routes principales :**
- `/dashboard-apprenant` : Dashboard apprenant
- `/cour/{id}` : Accès aux formations
- `/historique` : Historique d'apprentissage

---

## 5. Fonctionnalités Principales

### 5.1 Gestion des cours
- **CRUD complet** : Création, modification, suppression
- **Publication/Dépublication** : Contrôle de visibilité
- **Catégorisation** : Organisation par catégories
- **Validation administrative** : Processus d'approbation

### 5.2 Modules et leçons
- **Structure hiérarchique** : Cours > Modules > Leçons
- **Types de contenu** :
  - Documents (PDF, texte)
  - Vidéos (hébergées localement)
  - Leçons en direct (streaming)
- **Publication individuelle** : Contrôle fin de visibilité

### 5.3 Système de quiz
- **Création flexible** : Questions à choix multiples
- **Limitation des tentatives** : Nombre maximum configurable
- **Notation automatique** : Calcul des scores
- **Résultats détaillés** : Historique des tentatives

### 5.4 Suivi de progression
- **Progression par leçon** : Suivi temps réel
- **Historique complet** : Tous les cours consultés
- **Bookmarks** : Marquage des leçons favorites
- **Statistiques personnelles** : Tableaux de bord détaillés

### 5.5 Notifications
- **Système intégré** : Laravel Notifications
- **Types de notifications** :
  - Validation de compte formateur
  - Approbation de cours
  - Rappels de cours
  - Résultats de quiz
  - Sessions en direct

### 5.6 Paiements
- **Intégrations** : Moov, MTN, Celtiis
- **Callbacks sécurisés** : Validation automatique
- **Suivi des transactions** : Historique complet

### 5.7 Certificats
- **Génération PDF** : DomPDF
- **Personnalisation** : Templates modifiables
- **Téléchargement sécurisé** : Accès réservé aux apprenants

---

## 6. API et Routes

### 6.1 Routes Web principales
```php
// Authentification
GET|POST  /login
GET|POST  /register-apprenant
POST      /logout

// Dashboards
GET       /dashboard-admin
GET       /dashboard-trainer
GET       /dashboard-apprenant

// Gestion des cours
GET       /cour/{id}
GET       /formation
GET       /allcourse

// Apprentissage
GET       /lecon/video/{id}
GET       /lecon/document/{id}
GET       /quiz/{id}
```

### 6.2 Routes API principales
```php
// Quiz
GET       /api/quizzes/{quiz}/questions
POST      /api/quiz/{quiz}/submit
GET       /api/quizzes/{quiz}/results

// Progression
GET       /api/user/progress
POST      /api/user/progress/update

// Notifications
GET       /api/notifications
POST      /api/notifications/{id}/read

// Paiements
POST      /api/payment/initiate
GET       /api/payment/status/{id}
```

### 6.3 Middleware utilisés
- `auth` : Authentification requise
- `auth:sanctum` : API authentifiée
- `auth:apprenants` : Garde apprenants
- `admin_or_apprenant` : Accès admin/apprenant
- `role:Administrateur` : Rôle administrateur

---

## 7. Base de Données

### 7.1 Tables principales
- **users** : Utilisateurs de base
- **apprenants** : Profils apprenants
- **cours** : Formations
- **categories** : Classification des cours
- **modules** : Organisation des cours
- **leçons** : Contenu pédagogique
- **quizzes** : Tests d'évaluation
- **quiz_results** : Résultats des quiz
- **progressions** : Suivi d'apprentissage
- **inscriptions** : Inscriptions aux cours
- **notifications** : Système de notifications

### 7.2 Relations principales
```
User (1) ──── (N) Apprenant
User (1) ──── (N) Cours (created_by)
Categorie (1) ──── (N) Cours
Cours (1) ──── (N) Module
Module (1) ──── (N) Leçon
Cours (1) ──── (N) Quiz
Apprenant (N) ──── (N) Inscription (N) ──── (1) Cours
Apprenant (1) ──── (N) Progression (1) ──── (1) Leçon
```

### 7.3 Migrations importantes
Exécuter dans l'ordre :
1. `create_users_table`
2. `create_categories_table`
3. `create_cours_table`
4. `create_modules_table`
5. `create_leçons_table`
6. `create_inscriptions_table`
7. `create_progressions_table`
8. `create_quizzes_table`

---

## 8. Interface Utilisateur

### 8.1 Pages principales
- **HomePage** : Page d'accueil publique
- **LoginPage** : Connexion
- **SignUpPage** : Inscription apprenant
- **DashboardApprenant** : Espace personnel apprenant
- **DetailFormation** : Détails d'un cours
- **VideoPage** : Lecteur vidéo
- **QuizPage** : Interface de quiz

### 8.2 Composants Vue.js
- **Navigation** : NavBar, Footer
- **Formulaires** : Login, Register, Profile
- **Contenu** : CourseCard, LessonViewer, QuizForm
- **Dashboard** : Stats, Progress, History

### 8.3 Styles et responsive
- **Framework CSS** : Tailwind CSS
- **Composants** : Bootstrap 5 pour certains éléments
- **Responsive** : Design adaptatif mobile/desktop
- **Thème** : Palette de couleurs cohérente

---

## 9. Déploiement et Maintenance

### 9.1 Environnement de production
```bash
# Build des assets
npm run build

# Cache de configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Permissions des dossiers
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

### 9.2 Configuration serveur
**Apache (.htaccess) :**
```
RewriteEngine On
RewriteRule ^(.*)$ public/index.php [QSA,L]
```

**Nginx :**
```
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### 9.3 Monitoring et logs
- **Logs Laravel** : `storage/logs/laravel.log`
- **Logs serveur** : Apache/Nginx error logs
- **Commandes de diagnostic** :
  ```bash
  php artisan tinker  # Console interactive
  php artisan route:list  # Liste des routes
  php artisan migrate:status  # Status migrations
  ```

### 9.4 Sauvegarde
- **Base de données** : `mysqldump agrivision_academy > backup.sql`
- **Fichiers** : Sauvegarde du dossier `storage/`
- **Configuration** : Backup du fichier `.env`

---

## 10. Dépannage et FAQ

### 10.1 Problèmes courants

**Erreur d'authentification :**
```bash
# Vérifier les guards
php artisan tinker
>>> Auth::guard('apprenants')->check()
>>> Auth::guard('web')->check()
```

**Permissions manquantes :**
```bash
# Assigner un rôle
php scripts/assign_admin_role.php
```

**Routes non trouvées :**
```bash
php artisan route:clear
php artisan route:cache
```

### 10.2 Scripts de diagnostic
- `scripts/test_auth_flow.php` : Test du flux d'authentification
- `scripts/test_role_middleware.php` : Test des permissions
- `scripts/check_course_content.php` : Vérification du contenu
- `scripts/diagnose_spatie_roles.php` : Diagnostic des rôles

### 10.3 Commandes utiles
```bash
# Développement
php artisan serve
npm run dev

# Production
php artisan queue:work
php artisan schedule:run

# Maintenance
php artisan down
php artisan up
```

---

## 11. Évolutions Futures

### 11.1 Fonctionnalités en attente
Basé sur TODO.md :
- Finalisation du système de notifications côté frontend
- Amélioration de l'interface des dashboards
- Optimisation des performances de chargement

### 11.2 Améliorations possibles
- **Mobile App** : Application React Native
- **Gamification** : Système de badges et récompenses
- **IA** : Recommandations personnalisées
- **Analytics** : Tableaux de bord avancés
- **Intégrations** : Zoom pour les lives, Moodle pour le LMS

### 11.3 Maintenance
- **Sécurité** : Mises à jour régulières des dépendances
- **Performance** : Optimisation des requêtes, cache
- **Monitoring** : Logs centralisés, alertes
- **Sauvegarde** : Stratégie automatisée

---

## 12. Annexes

### 12.1 Glossaire
- **Inertia.js** : Framework pour applications monolithiques modernes
- **Sanctum** : Système d'authentification API Laravel
- **Guard** : Mécanisme d'authentification Laravel
- **Middleware** : Couche intermédiaire pour filtrer les requêtes
- **Seeder** : Classe pour peupler la base de données
- **Migration** : Fichier décrivant les changements de schéma DB

### 12.2 Exemples de code

**Création d'un cours (Controller) :**
```php
public function store(Request $request)
{
    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'required|string',
        'categorie_id' => 'required|exists:categories,id',
    ]);

    $cours = Cours::create([
        ...$validated,
        'user_id' => auth()->id(),
        'is_published' => false,
    ]);

    return redirect()->route('cours.show', $cours);
}
```

**Composant Vue.js (Quiz) :**
```vue
<template>
  <div class="quiz-container">
    <h2>{{ quiz.question }}</h2>
    <div v-for="option in quiz.options" :key="option.id">
      <input type="radio" :value="option.id" v-model="selectedOption">
      {{ option.text }}
    </div>
    <button @click="submitAnswer">Valider</button>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const props = defineProps(['quiz'])
const selectedOption = ref(null)

const submitAnswer = () => {
  // Logique de soumission
}
</script>
```

### 12.3 Références
- [Documentation Laravel](https://laravel.com/docs)
- [Documentation Vue.js](https://vuejs.org/guide/)
- [Documentation Inertia.js](https://inertiajs.com/)
- [Documentation Spatie Permission](https://spatie.be/docs/laravel-permission)
- [Documentation Tailwind CSS](https://tailwindcss.com/docs)

---

**Date de création** : Décembre 2024
**Version** : 1.0
**Auteur** : Équipe de développement Agrivision Academy
