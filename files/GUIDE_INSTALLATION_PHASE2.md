# 🚀 Guide d'installation — Nouvelles fonctionnalités
## Moov Africa ITSM — Phase 2

---

## 📦 Récapitulatif des fichiers livrés

| Fichier | Destination dans le projet |
|---------|---------------------------|
| `ProfileController.php` | `app/Http/Controllers/ProfileController.php` |
| `PasswordResetLinkController.php` | `app/Http/Controllers/Auth/PasswordResetLinkController.php` |
| `NewPasswordController.php` | `app/Http/Controllers/Auth/NewPasswordController.php` |
| `ReportController.php` | `app/Http/Controllers/ReportController.php` |
| `NotificationController.php` | `app/Http/Controllers/NotificationController.php` |
| `TicketCreated.php` | `app/Notifications/TicketCreated.php` |
| `TicketStatusChanged.php` | `app/Notifications/TicketStatusChanged.php` |
| `TicketAssigned.php` | `app/Notifications/TicketAssigned.php` |
| `NouveauCommentaire.php` | `app/Notifications/NouveauCommentaire.php` |
| `profile/show.blade.php` | `resources/views/profile/show.blade.php` |
| `auth/forgot-password.blade.php` | `resources/views/auth/forgot-password.blade.php` |
| `auth/reset-password.blade.php` | `resources/views/auth/reset-password.blade.php` |
| `reports/index.blade.php` | `resources/views/reports/index.blade.php` |
| `new_routes_to_add.php` | Intégrer dans `routes/web.php` |
| `_modifications_app.blade.php` | Guide de modifications du layout |
| `_notification_hooks.php` | Guide d'ajouts dans les controllers |
| Migration notifications | `database/migrations/..._create_notifications_table.php` |
| Migration password_reset | `database/migrations/..._create_password_reset_tokens_table.php` |

---

## ⚙️ Étapes d'installation

### Étape 1 — Copier tous les fichiers
Copiez chaque fichier livré dans son dossier de destination indiqué ci-dessus.

---

### Étape 2 — Exécuter les migrations
```bash
php artisan migrate
```
> Crée les tables `notifications` et `password_reset_tokens`.

---

### Étape 3 — Ajouter les routes dans `routes/web.php`

Ouvrez `routes/web.php` et ajoutez **à l'intérieur** du bloc `Route::middleware('auth')` :

```php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;

// Profil
Route::get('/profile',          [ProfileController::class, 'show'])->name('profile.show');
Route::put('/profile',          [ProfileController::class, 'update'])->name('profile.update');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

// Notifications (API AJAX)
Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/',              [NotificationController::class, 'index'])->name('index');
    Route::get('/count',         [NotificationController::class, 'count'])->name('count');
    Route::patch('/{id}/read',   [NotificationController::class, 'markAsRead'])->name('read');
    Route::patch('/read-all',    [NotificationController::class, 'markAllAsRead'])->name('read-all');
});

// Rapports
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/',       [ReportController::class, 'index'])->name('index');
    Route::get('/export', [ReportController::class, 'exportCsv'])->name('export-csv');
});
```

**À l'EXTÉRIEUR** du bloc auth (avant ou après) :
```php
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password',        [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password',       [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password',        [NewPasswordController::class, 'store'])->name('password.store');
});
```

---

### Étape 4 — Modifier `layouts/app.blade.php`

#### 4a. Ajouter la cloche de notifications dans le **topbar** (barre du haut)
Copiez le bloc `notif-wrapper` du fichier `_modifications_app.blade.php`.

#### 4b. Ajouter les liens dans la **sidebar**
```blade
{{-- Lien Mon profil (pour tous) --}}
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
       href="{{ route('profile.show') }}">
        <i class="bi bi-person-circle"></i>
        <span>Mon profil</span>
    </a>
</li>

{{-- Lien Rapports (admin + technicien seulement) --}}
@if(auth()->user()->isInternal())
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
       href="{{ route('reports.index') }}">
        <i class="bi bi-bar-chart-line"></i>
        <span>Rapports</span>
    </a>
</li>
@endif
```

#### 4c. Ajouter le script notifications dans `@push('scripts')` à la fin du layout
Copiez le bloc `<script>` du fichier `_modifications_app.blade.php`.

#### 4d. Ajouter le meta csrf-token dans `<head>` (si pas déjà présent)
```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

---

### Étape 5 — Modifier `auth/login.blade.php`

Ajoutez le lien "Mot de passe oublié ?" avant le bouton Se connecter :
```blade
<div class="text-end mb-3">
    <a href="{{ route('password.request') }}"
       class="small text-decoration-none fw-medium"
       style="color:var(--moov-orange, #FF6B00);">
        <i class="bi bi-question-circle me-1"></i>Mot de passe oublié ?
    </a>
</div>
```

---

### Étape 6 — Ajouter les notifications dans les controllers

Suivez le fichier `_notification_hooks.php` pour intégrer les appels `->notify(...)` dans :
- `TicketController.php` → méthodes `store()`, `update()`, `updateStatut()`
- `SuiviController.php` → méthode `store()`

---

### Étape 7 — Configurer l'email

Modifiez votre `.env` selon le fichier `email_config.env.txt`.

**Pour le développement local (recommandé) :**
```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@moov-africa.ci"
MAIL_FROM_NAME="Moov Africa CI"
```

Après modification : `php artisan config:clear`

Pour tester, le lien de réinitialisation apparaît dans `storage/logs/laravel.log`.

---

### Étape 8 — Ajouter `Notifiable` au Model User (si pas déjà présent)

Vérifiez que `app/Models/User.php` contient bien :
```php
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;
    // ...
}
```

---

### Étape 9 — Vider les caches
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

---

## ✅ Fonctionnalités livrées

### 1. 👤 Profil utilisateur (`/profile`)
- Modifier nom, téléphone
- Clients : modifier numéro Moov, type de contrat, agence
- Changer le mot de passe avec vérification de l'ancien
- Statistiques personnalisées selon le rôle
- Affichage toggle pour voir/masquer le mot de passe

### 2. 🔑 Réinitialisation du mot de passe
- Page "Mot de passe oublié" (`/forgot-password`)
- Email de réinitialisation avec lien sécurisé
- Page de saisie du nouveau mot de passe (`/reset-password/{token}`)
- Lien dans la page de connexion

### 3. 🔔 Notifications en temps réel
- Cloche dans le topbar avec compteur
- Polling automatique toutes les 30 secondes
- Notifications déclenchées pour :
  - Nouveau ticket → admins
  - Changement de statut → client + admins
  - Ticket assigné → technicien
  - Nouveau commentaire → destinataires concernés
- Marquer lu individuellement ou tout marquer lu
- Clic sur notification redirige vers le ticket

### 4. 📊 Rapports & Statistiques avancés (`/reports`)
- KPIs : total, nouveaux, en cours, résolus, clos, délai moyen
- Graphique d'évolution sur 30 jours (Chart.js)
- Donut par catégorie
- Barres de progression par priorité
- Tableau par agence (admin)
- Performance techniciens avec taux de résolution (admin)
- Filtres par date et agence

### 5. 📤 Export CSV
- Bouton d'export depuis la page rapports
- Respecte les filtres actifs (dates, agence)
- Compatible Excel (BOM UTF-8, séparateur `;`)
- Colonnes : Numéro, Titre, Catégorie, Priorité, Statut, Client, Technicien, Agence, Dates, Délai

### 6. ⏱️ Gestion SLA
- SLA définis par priorité :
  - Critique : 4h
  - Urgent : 8h
  - Moyen : 24h
  - Faible : 72h
- Tableau de suivi dans la page rapports
- Tickets dépassés signalés en rouge
- Temps restant affiché pour les tickets ouverts

---

## 🔐 Permissions par rôle

| Fonctionnalité | Admin | Technicien | Client |
|---------------|-------|-----------|--------|
| Modifier son profil | ✅ | ✅ | ✅ |
| Changer son mot de passe | ✅ | ✅ | ✅ |
| Réinitialiser par email | ✅ | ✅ | ✅ |
| Voir les notifications | ✅ | ✅ | ✅ |
| Accéder aux rapports | ✅ | ✅ | ❌ |
| Export CSV | ✅ | ✅ | ❌ |
| Voir stats par agence | ✅ | ❌ | ❌ |
| Voir perf. techniciens | ✅ | ❌ | ❌ |
