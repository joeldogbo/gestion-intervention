{{--
    Composant : champ de saisie avec Leaflet.js + Nominatim (OpenStreetMap — GRATUIT, sans clé API).
    Props :
      - $name        : nom du champ
      - $label       : libellé affiché
      - $required    : booléen
      - $value       : valeur initiale
      - $placeholder : placeholder du champ
--}}
@props([
    'name'        => 'localisation',
    'label'       => 'Localisation',
    'required'    => false,
    'value'       => '',
    'placeholder' => 'Rechercher une adresse...',
])
@php
    $fieldId  = $name;
    $mapId    = $fieldId . '_map';
    $latId    = $fieldId . '_lat';
    $lngId    = $fieldId . '_lng';
    $listId   = $fieldId . '_suggestions';
@endphp

<div class="mb-4 osm-autocomplete-wrapper" id="wrapper_{{ $fieldId }}">
    <label for="{{ $fieldId }}" class="form-label fw-semibold text-blue">
        <i class="bi bi-map me-1 text-orange"></i>
        {{ $label }}
        @if ($required) <span class="text-danger">*</span> @endif
    </label>

    {{-- Champ de saisie --}}
    <div class="position-relative">
        <span class="position-absolute top-50 translate-middle-y" style="left:14px;z-index:2;pointer-events:none;">
            <i class="bi bi-geo-alt-fill text-orange" style="font-size:1.1rem;"></i>
        </span>
        <input
            type="text"
            id="{{ $fieldId }}"
            name="{{ $name }}"
            class="form-control form-control-moov ps-5 @error($name) is-invalid @enderror"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            autocomplete="off"
            {{ $required ? 'required' : '' }}>

        {{-- Spinner --}}
        <span id="{{ $fieldId }}_spinner" class="position-absolute top-50 translate-middle-y"
              style="right:14px;display:none;">
            <span class="spinner-border spinner-border-sm text-orange" role="status"></span>
        </span>

        {{-- Liste de suggestions --}}
        <ul id="{{ $listId }}"
            class="list-unstyled shadow-sm bg-white border rounded-3 mb-0 position-absolute w-100"
            style="top:calc(100% + 4px);left:0;z-index:9999;max-height:220px;overflow-y:auto;display:none;"></ul>
    </div>

    {{-- Champs cachés lat/lng --}}
    <input type="hidden" id="{{ $latId }}" name="{{ $name }}_lat" value="{{ old($name . '_lat') }}">
    <input type="hidden" id="{{ $lngId }}" name="{{ $name }}_lng" value="{{ old($name . '_lng') }}">

    @error($name)
        <div class="text-danger small d-flex align-items-center gap-1 mt-1">
            <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
        </div>
    @enderror

    <div class="form-text mt-1">
        <i class="bi bi-info-circle me-1 text-blue"></i>
        Tapez une adresse et sélectionnez dans la liste pour localiser précisément.
    </div>

    {{-- Carte Leaflet --}}
    <div id="{{ $mapId }}" class="mt-3 rounded-3 border overflow-hidden"
         style="height:220px;display:none;border-radius:12px!important;"></div>
</div>

@once
@push('scripts')
{{-- Leaflet CSS + JS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    .osm-suggestion-item {
        padding: 10px 14px;
        cursor: pointer;
        font-size: 0.875rem;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .osm-suggestion-item:hover {
        background: rgba(255,107,0,0.07);
        color: var(--moov-blue);
    }
    .osm-suggestion-item:last-child { border-bottom: none; }
</style>

<script>
(function () {
    const maps   = {};   // instances Leaflet par fieldId
    const timers = {};   // debounce

    function initOsmField(wrapper) {
        const fieldId = wrapper.id.replace('wrapper_', '');
        const input    = document.getElementById(fieldId);
        const latInput = document.getElementById(fieldId + '_lat');
        const lngInput = document.getElementById(fieldId + '_lng');
        const list     = document.getElementById(fieldId + '_suggestions');
        const mapDiv   = document.getElementById(fieldId + '_map');
        const spinner  = document.getElementById(fieldId + '_spinner');
        if (!input) return;

        // Si valeur initiale, afficher la carte
        if (input.value.trim()) {
            geocodeAndShow(input.value.trim(), fieldId, mapDiv, latInput, lngInput, false);
        }

        input.addEventListener('input', function () {
            clearTimeout(timers[fieldId]);
            const q = this.value.trim();
            list.style.display = 'none';
            list.innerHTML = '';
            if (q.length < 3) return;

            timers[fieldId] = setTimeout(function () {
                if (spinner) spinner.style.display = 'inline-block';
                fetch('https://nominatim.openstreetmap.org/search?format=json&q='
                    + encodeURIComponent(q)
                    + '&addressdetails=1&limit=6&accept-language=fr', {
                    headers: { 'Accept-Language': 'fr' }
                })
                .then(r => r.json())
                .then(results => {
                    if (spinner) spinner.style.display = 'none';
                    list.innerHTML = '';
                    if (!results.length) {
                        list.innerHTML = '<li class="osm-suggestion-item text-secondary"><i class="bi bi-exclamation-circle me-2"></i>Aucun résultat</li>';
                        list.style.display = 'block';
                        return;
                    }
                    results.forEach(function (r) {
                        const li = document.createElement('li');
                        li.className = 'osm-suggestion-item';
                        li.innerHTML = '<i class="bi bi-pin-map text-orange flex-shrink-0"></i><span>' + r.display_name + '</span>';
                        li.addEventListener('click', function () {
                            input.value = r.display_name;
                            if (latInput) latInput.value = r.lat;
                            if (lngInput) lngInput.value = r.lon;
                            list.style.display = 'none';
                            showMap(fieldId, mapDiv, parseFloat(r.lat), parseFloat(r.lon), r.display_name);
                        });
                        list.appendChild(li);
                    });
                    list.style.display = 'block';
                })
                .catch(() => { if (spinner) spinner.style.display = 'none'; });
            }, 400);
        });

        // Fermer la liste si clic ailleurs
        document.addEventListener('click', function (e) {
            if (!wrapper.contains(e.target)) list.style.display = 'none';
        });
    }

    function geocodeAndShow(address, fieldId, mapDiv, latInput, lngInput, setVal) {
        fetch('https://nominatim.openstreetmap.org/search?format=json&q='
            + encodeURIComponent(address) + '&limit=1&accept-language=fr')
        .then(r => r.json())
        .then(results => {
            if (!results.length) return;
            const r = results[0];
            if (latInput && !latInput.value) latInput.value = r.lat;
            if (lngInput && !lngInput.value) lngInput.value = r.lon;
            showMap(fieldId, mapDiv, parseFloat(r.lat), parseFloat(r.lon), address);
        })
        .catch(() => {});
    }

    function showMap(fieldId, mapDiv, lat, lng, title) {
        if (!mapDiv) return;
        mapDiv.style.display = 'block';
        if (maps[fieldId]) {
            maps[fieldId].setView([lat, lng], 15);
            // Supprimer vieux markers
            maps[fieldId].eachLayer(function (l) {
                if (l instanceof L.Marker) maps[fieldId].removeLayer(l);
            });
        } else {
            maps[fieldId] = L.map(mapDiv).setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                maxZoom: 19
            }).addTo(maps[fieldId]);
        }
        L.marker([lat, lng]).addTo(maps[fieldId]).bindPopup(title).openPopup();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.osm-autocomplete-wrapper').forEach(initOsmField);
    });
})();
</script>
@endpush
@endonce
