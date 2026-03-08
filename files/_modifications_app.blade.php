{{--
====================================================================
MODIFICATIONS À APPORTER DANS resources/views/layouts/app.blade.php
====================================================================
--}}

{{-- ===================================================
     1. DANS LA SIDEBAR — Ajouter après le menu tickets
     (chercher la section @if(auth()->user()->isClient()) dans la sidebar)
     =================================================== --}}

{{-- Lien Mon Profil (visible par tous) --}}
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
       href="{{ route('profile.show') }}">
        <i class="bi bi-person-circle"></i>
        <span>Mon profil</span>
    </a>
</li>

{{-- Lien Rapports — visible uniquement pour admin et technicien --}}
@if(auth()->user()->isInternal())
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
       href="{{ route('reports.index') }}">
        <i class="bi bi-bar-chart-line"></i>
        <span>Rapports</span>
    </a>
</li>
@endif


{{-- ===================================================
     2. DANS LE TOPBAR — Ajouter la cloche de notifications
     (avant ou après le bouton "Nouveau ticket")
     =================================================== --}}

{{-- Cloche notifications --}}
<div class="position-relative me-2" id="notif-wrapper">
    <button class="btn btn-sm btn-light rounded-circle position-relative"
            id="notifBtn"
            style="width:36px;height:36px;padding:0;"
            title="Notifications">
        <i class="bi bi-bell fs-5"></i>
        <span id="notifBadge"
              class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
              style="font-size:0.6rem;display:none;">0</span>
    </button>

    {{-- Dropdown notifications --}}
    <div id="notifDropdown"
         class="card border-0 shadow"
         style="display:none;position:absolute;right:0;top:calc(100% + 8px);width:340px;z-index:9999;border-radius:16px;overflow:hidden;">

        <div class="card-header bg-white d-flex align-items-center justify-content-between py-3 px-4 border-0"
             style="border-bottom:1px solid #f0f0f0 !important;">
            <span class="fw-semibold text-blue">Notifications</span>
            <button class="btn btn-link btn-sm text-secondary p-0 text-decoration-none"
                    id="markAllReadBtn" style="font-size:0.78rem;">
                Tout marquer lu
            </button>
        </div>

        <div id="notifList" class="p-0" style="max-height:380px;overflow-y:auto;">
            <div class="text-center py-4 text-secondary small" id="notifEmpty">
                <i class="bi bi-bell-slash fs-3 d-block mb-2 text-orange-light"></i>
                Aucune notification
            </div>
        </div>
    </div>
</div>


{{-- ===================================================
     3. DANS LA VUE login.blade.php — Ajouter le lien
     "Mot de passe oublié ?" dans le formulaire,
     après le champ password et avant le bouton submit
     =================================================== --}}

<div class="text-end mb-3">
    <a href="{{ route('password.request') }}"
       class="small text-decoration-none fw-medium"
       style="color:var(--moov-orange, #FF6B00);">
        <i class="bi bi-question-circle me-1"></i>Mot de passe oublié ?
    </a>
</div>


{{-- ===================================================
     4. SCRIPT NOTIFICATIONS — Ajouter dans @push('scripts')
     du layout app.blade.php (à la fin du fichier)
     =================================================== --}}
@push('scripts')
<script>
// ---- Polling notifications toutes les 30 secondes ----
(function initNotifications() {
    const btn      = document.getElementById('notifBtn');
    const dropdown = document.getElementById('notifDropdown');
    const badge    = document.getElementById('notifBadge');
    const list     = document.getElementById('notifList');
    const empty    = document.getElementById('notifEmpty');
    const markAll  = document.getElementById('markAllReadBtn');

    if (!btn) return;

    // Couleurs par type
    const colors = {
        primary:   '#0d6efd',
        warning:   '#ffc107',
        success:   '#198754',
        secondary: '#6c757d',
        info:      '#0dcaf0',
        danger:    '#dc3545',
    };

    function renderNotifications(notifications) {
        if (!notifications.length) {
            list.innerHTML = '';
            empty.style.display = '';
            return;
        }
        empty.style.display = 'none';
        list.innerHTML = notifications.map(n => `
            <div class="notif-item d-flex gap-3 px-4 py-3 ${!n.read_at ? 'bg-orange-light' : ''}"
                 style="border-bottom:1px solid #f8f8f8;cursor:pointer;"
                 data-id="${n.id}" data-url="${n.data.url || '#'}">
                <div style="width:36px;height:36px;border-radius:10px;background:${colors[n.data.color]||'#eee'}22;
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi ${n.data.icon || 'bi-bell'}" style="color:${colors[n.data.color]||'#888'};"></i>
                </div>
                <div class="flex-grow-1" style="min-width:0;">
                    <div class="small fw-medium text-dark text-truncate">${n.data.message || ''}</div>
                    <div class="text-secondary" style="font-size:0.72rem;">${n.created_at}</div>
                </div>
                ${!n.read_at ? '<div style="width:8px;height:8px;border-radius:50%;background:var(--moov-orange);flex-shrink:0;margin-top:6px;"></div>' : ''}
            </div>
        `).join('');

        // Clic sur une notification
        list.querySelectorAll('.notif-item').forEach(el => {
            el.addEventListener('click', function() {
                const id  = this.dataset.id;
                const url = this.dataset.url;
                fetch(`/notifications/${id}/read`, {
                    method: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                }).then(() => { if (url !== '#') window.location.href = url; });
            });
        });
    }

    function fetchNotifications() {
        fetch('/notifications')
            .then(r => r.json())
            .then(data => {
                const count = data.unread_count;
                badge.textContent = count > 9 ? '9+' : count;
                badge.style.display = count > 0 ? '' : 'none';
                renderNotifications(data.notifications);
            })
            .catch(() => {});
    }

    // Toggle dropdown
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        const visible = dropdown.style.display !== 'none';
        dropdown.style.display = visible ? 'none' : 'block';
        if (!visible) fetchNotifications();
    });

    // Fermer en cliquant ailleurs
    document.addEventListener('click', () => { dropdown.style.display = 'none'; });
    dropdown.addEventListener('click', e => e.stopPropagation());

    // Marquer tout comme lu
    markAll.addEventListener('click', function() {
        fetch('/notifications/read-all', {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        }).then(() => fetchNotifications());
    });

    // Polling initial + toutes les 30s
    fetchNotifications();
    setInterval(fetchNotifications, 30000);
})();
</script>
@endpush
