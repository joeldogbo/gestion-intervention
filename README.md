# 📘 README — Moov Africa CI · Helpdesk ITSM

> Système de Gestion des Interventions Techniques — Laravel 12 / PHP 8.2

---

## 🗂️ Structure du projet

```
helpdesk-moovafrica/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/
│   │   │   ├── PasswordResetLinkController.php
│   │   │   └── NewPasswordController.php
│   │   ├── ProfileController.php
│   │   ├── ReportController.php
│   │   ├── NotificationController.php
│   │   ├── TicketController.php
│   │   ├── InterventionController.php
│   │   └── ...
│   ├── Models/
│   │   ├── User.php           (roles : admin / technicien / client)
│   │   ├── Ticket.php
│   │   ├── Intervention.php
│   │   ├── Suivi.php
│   │   ├── Historique.php
│   │   └── Agence.php
│   └── Notifications/
│       ├── TicketCreated.php
│       ├── TicketStatusChanged.php
│       ├── TicketAssigned.php
│       └── NouveauCommentaire.php
├── database/migrations/
│   ├── 2024_01_01_000001_create_agences_table.php
│   ├── 2024_01_01_000002_create_users_table.php
│   ├── 2024_01_01_000003_create_tickets_table.php
│   ├── 2024_01_01_000004_create_interventions_table.php
│   ├── 2024_01_01_000005_create_suivis_table.php
│   ├── 2024_01_01_000006_create_historiques_table.php
│   └── 2024_01_01_000007_create_notifications_table.php
│   ⚠️  NE PAS créer 000008_create_password_reset_tokens_table.php
│      → cette table est générée automatiquement par Laravel 12
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php      (layout principal — responsive)
│   ├── auth/
│   │   ├── login.blade.php
│   │   ├── forgot-password.blade.php
│   │   └── reset-password.blade.php
│   ├── profile/
│   │   └── show.blade.php
│   ├── reports/
│   │   └── index.blade.php
│   ├── tickets/
│   ├── interventions/
│   └── ...
└── routes/
    └── web.php
```

---

## ⚙️ Installation

### Prérequis
- PHP 8.2+
- Laravel 12
- MySQL 8+
- Composer

### 1 — Cloner et installer les dépendances
```bash
git clone ...
cd helpdesk-moovafrica
composer install
cp .env.example .env
php artisan key:generate
```

### 2 — Configurer la base de données dans `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=helpdesk_moovafrica
DB_USERNAME=root
DB_PASSWORD=
```

### 3 — Migrations et seeders
```bash
php artisan migrate --seed
# ou pour repartir de zéro :
php artisan migrate:fresh --seed
```

> ⚠️ **Important Laravel 12** : la table `password_reset_tokens` est créée automatiquement.
> Ne pas créer de migration séparée pour cette table (erreur `42S01 : table already exists`).

### 4 — Configuration email

**Mode développement (recommandé — aucune config requise) :**
```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@moov-africa.ci"
MAIL_FROM_NAME="Moov Africa CI"
```
Le lien de réinitialisation apparaît dans `storage/logs/laravel.log` — cherchez `reset-password`.

**Mode production (Gmail) :**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre@gmail.com
MAIL_PASSWORD="xxxx xxxx xxxx xxxx"   # App Password Google (16 caractères)
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@moov-africa.ci"
MAIL_FROM_NAME="Moov Africa CI"
```
> Le mot de passe normal Gmail ne fonctionne plus. Il faut un **App Password** :
> Compte Google → Sécurité → Validation en 2 étapes → Mots de passe des applications.

### 5 — Vider les caches
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### 6 — Lancer le serveur
```bash
php artisan serve
```
Accès : http://127.0.0.1:8000

---

## 🔐 Comptes de test (seeders)

| Rôle        | Email                        | Mot de passe |
|-------------|------------------------------|--------------|
| Admin       | admin@moov-africa.ci         | password     |
| Technicien  | technicien@moov-africa.ci    | password     |
| Client      | client@moov-africa.ci        | password     |

---

## 🧩 Fonctionnalités

### Phase 1 (base)
- Gestion des tickets (création, suivi, statuts)
- Gestion des interventions techniques
- Gestion des utilisateurs et agences
- Historique des actions
- Commentaires (publics et privés)
- Tableau de bord avec statistiques

### Phase 2 (ajouts)

#### 👤 Profil utilisateur (`/profile`)
- Modification nom, téléphone
- Clients : numéro Moov, type contrat, agence
- Changement de mot de passe (validation de l'ancien)
- Stats personnalisées par rôle

#### 🔑 Réinitialisation de mot de passe
- Lien "Mot de passe oublié ?" sur la page de connexion
- Envoi d'un email avec lien sécurisé
- Formulaire de saisie du nouveau mot de passe

#### 🔔 Notifications temps réel
- **Polling toutes les 10 secondes** (sans rechargement de page)
- Toast animé à chaque nouvelle notification
- Cloche avec badge et animation
- Dropdown avec liste des 10 dernières notifications
- Marquer lu individuellement ou tout marquer lu
- Déclencheurs : nouveau ticket, changement statut, assignation, commentaire

#### 📊 Rapports & Statistiques (`/reports`)
- Filtres date et agence
- 6 KPIs (total, nouveaux, en cours, résolus, clos, délai moyen)
- Graphique évolution 30 jours (Chart.js)
- Donut catégories, barres priorités
- Tableau performance techniciens
- Suivi SLA (délais : critique 4h, urgent 8h, moyen 24h, faible 72h)
- Export CSV compatible Excel (UTF-8 BOM, séparateur `;`)

---

## 📱 Interface responsive

Le layout `app.blade.php` est entièrement responsive :

| Écran         | Comportement |
|---------------|--------------|
| > 991px       | Sidebar fixe visible en permanence |
| ≤ 991px       | Bouton hamburger ☰ — sidebar en tiroir avec overlay |
| ≤ 575px       | Sidebar max 84% largeur, nom utilisateur masqué dans topbar, bouton ticket icône seule |

**Interactions hamburger :**
- Clic bouton → ouvre/ferme la sidebar
- Clic sur l'overlay sombre → ferme
- Touche `Échap` → ferme
- Clic sur un lien de navigation → ferme (mobile)
- Resize vers desktop → ferme automatiquement

---

## 🛣️ Routes principales

```php
// Auth
GET  /login                          → login
POST /login                          → authentification
POST /logout                         → déconnexion
GET  /forgot-password                → formulaire email reset
POST /forgot-password                → envoi du lien
GET  /reset-password/{token}         → formulaire nouveau mdp
POST /reset-password                 → enregistrement nouveau mdp

// App (auth requis)
GET  /dashboard                      → tableau de bord
GET  /tickets                        → liste tickets
GET  /tickets/create                 → créer ticket
GET  /tickets/{id}                   → détail ticket
GET  /interventions                  → liste interventions
GET  /reports                        → rapports (admin/technicien)
GET  /reports/export                 → export CSV
GET  /profile                        → profil utilisateur
PUT  /profile                        → modifier infos
PUT  /profile/password               → changer mot de passe

// API Notifications (AJAX)
GET   /notifications                 → liste + compteur non lus
PATCH /notifications/{id}/read       → marquer lu
PATCH /notifications/read-all        → tout marquer lu

// Admin uniquement
GET  /users                          → gestion utilisateurs
GET  /agences                        → gestion agences
```

---

## 🐛 Problèmes connus et solutions

### `$this->middleware()` dans le constructeur
**Erreur :** `Call to undefined method ... ::middleware()`
**Cause :** Laravel 12 a supprimé cette méthode dans les contrôleurs.
**Solution :** Remplacer par `abort(403)` directement dans chaque méthode.

```php
// ❌ Laravel < 10
public function __construct() {
    $this->middleware(fn($r,$n) => auth()->user()->isClient() ? abort(403) : $n($r));
}

// ✅ Laravel 12
public function index() {
    if (auth()->user()->isClient()) abort(403);
    // ...
}
```

### Table `password_reset_tokens` déjà existante
**Erreur :** `SQLSTATE[42S01]: Base table or view already exists`
**Cause :** Laravel 12 génère cette table automatiquement via ses migrations internes.
**Solution :** Supprimer `database/migrations/..._create_password_reset_tokens_table.php`.

### Erreur SMTP Gmail 535
**Erreur :** `Username and Password not accepted`
**Cause :** Google n'accepte plus les mots de passe normaux pour SMTP.
**Solution :** Utiliser un App Password (16 caractères) ou passer en `MAIL_MAILER=log` en développement.

---

## 🔧 Permissions par rôle

| Fonctionnalité          | Admin | Technicien | Client |
|-------------------------|:-----:|:----------:|:------:|
| Voir tous les tickets   | ✅    | ✅         | ❌     |
| Créer un ticket         | ✅    | ✅         | ✅     |
| Assigner un ticket      | ✅    | ❌         | ❌     |
| Gérer les interventions | ✅    | ✅         | ❌     |
| Voir les rapports       | ✅    | ✅         | ❌     |
| Exporter CSV            | ✅    | ✅         | ❌     |
| Gérer utilisateurs      | ✅    | ❌         | ❌     |
| Gérer agences           | ✅    | ❌         | ❌     |
| Modifier son profil     | ✅    | ✅         | ✅     |
| Recevoir notifications  | ✅    | ✅         | ✅     |

---

## 📦 Dépendances front-end (CDN)

| Librairie        | Version | Usage |
|------------------|---------|-------|
| Bootstrap        | 5.3.2   | Layout, composants UI |
| Bootstrap Icons  | 1.11.3  | Icônes |
| Google Fonts     | Inter   | Typographie |
| Chart.js         | 4.4.0   | Graphiques rapports |

---

*© 2025 Moov Africa CI — Projet académique*
