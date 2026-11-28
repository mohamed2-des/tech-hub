@php
    $record = $getRecord();
    $user = $record->user ?? null;
    $zone = $user->zone ?? null;
    
    // Get technician location
    $techLat = $user->lat ?? null;
    $techLng = $user->long ?? null;
    
    // Determine map center and get coordinates
    $coordinates = [];
    if ($zone && $zone->points) {
        $coordinates = $zone->getPolygonCoordinates();
        $centerLat = $zone->min_lat && $zone->max_lat ? ($zone->min_lat + $zone->max_lat) / 2 : ($techLat ?? 24.7136);
        $centerLng = $zone->min_lng && $zone->max_lng ? ($zone->min_lng + $zone->max_lng) / 2 : ($techLng ?? 46.6753);
    } else {
        $centerLat = $techLat ?? 24.7136;
        $centerLng = $techLng ?? 46.6753;
    }
    
    $mapId = 'map-' . uniqid();
    $containerId = 'container-' . uniqid();
    $polygonCoords = !empty($coordinates) ? array_map(function($coord) {
        return [$coord['lat'], $coord['lng']];
    }, $coordinates) : [];
@endphp

<style>
    .zone-map-container {
        position: relative;
        transition: all 0.3s ease;
    }
    
    .zone-map-container.fullscreen {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 9999 !important;
        background: white;
        padding: 0 !important;
        margin: 0 !important;
        border-radius: 0 !important;
    }
    
    .dark .zone-map-container.fullscreen {
        background: #111827;
    }
    
    .zone-map-container.fullscreen .map-wrapper {
        height: calc(100vh - 120px) !important;
        border-radius: 0 !important;
    }
    
    .zone-map-container.fullscreen .info-cards {
        padding: 1rem;
    }
    
    .map-wrapper {
        position: relative;
        height: 400px;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        border: 1px solid #e5e7eb;
    }
    
    .dark .map-wrapper {
        border-color: #374151;
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.3);
    }
    
    .map-controls {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 1000;
        display: flex;
        gap: 8px;
    }
    
    .map-control-btn {
        width: 36px;
        height: 36px;
        background: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        transition: all 0.2s ease;
    }
    
    .dark .map-control-btn {
        background: #1f2937;
        color: #e5e7eb;
    }
    
    .map-control-btn:hover {
        background: #f3f4f6;
        transform: scale(1.05);
    }
    
    .dark .map-control-btn:hover {
        background: #374151;
    }
    
    .map-control-btn svg {
        width: 18px;
        height: 18px;
        color: #4b5563;
    }
    
    .dark .map-control-btn svg {
        color: #9ca3af;
    }
    
    .info-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.2s ease;
    }
    
    .dark .info-card {
        background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
        border-color: #374151;
    }
    
    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .info-card-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .info-card-icon.blue {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    }
    
    .dark .info-card-icon.blue {
        background: linear-gradient(135deg, #1e3a5f 0%, #1e40af 100%);
    }
    
    .info-card-icon.red {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    }
    
    .dark .info-card-icon.red {
        background: linear-gradient(135deg, #5f1e1e 0%, #991b1b 100%);
    }
    
    .legend-bar {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 16px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 16px;
    }
    
    .dark .legend-bar {
        background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
        border-color: #374151;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #64748b;
    }
    
    .dark .legend-item {
        color: #94a3b8;
    }
    
    .legend-dot {
        width: 12px;
        height: 12px;
        border-radius: 3px;
    }
    
    .legend-dot.zone {
        background: linear-gradient(135deg, #93c5fd 0%, #60a5fa 100%);
        border: 2px solid #3b82f6;
    }
    
    .legend-dot.technician {
        background: linear-gradient(135deg, #fca5a5 0%, #f87171 100%);
        border: 2px solid #ef4444;
        border-radius: 50%;
    }
</style>

<div id="{{ $containerId }}" class="zone-map-container space-y-4">
    {{-- Info Cards --}}
    <div class="info-cards grid grid-cols-1 sm:grid-cols-2 gap-3">
        {{-- Zone Info Card --}}
        <div class="info-card">
            <div class="info-card-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 22px; height: 22px;" class="text-blue-600 dark:text-blue-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ __('dashboard.technician.zone') }}</p>
                @if($zone)
                    <p class="text-base font-semibold text-gray-900 dark:text-white truncate">{{ $zone->name }}</p>
                @else
                    <p class="text-sm text-gray-400 italic">{{ __('dashboard.technician.no_zone') }}</p>
                @endif
            </div>
            @if($zone)
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $zone->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400' : 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400' }}">
                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $zone->is_active ? 'bg-green-500' : 'bg-red-500' }}"></span>
                    {{ $zone->is_active ? __('dashboard.technician.active') : __('dashboard.technician.inactive') }}
                </span>
            @endif
        </div>
        
        {{-- Location Info Card --}}
        <div class="info-card">
            <div class="info-card-icon red">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 22px; height: 22px;" class="text-red-600 dark:text-red-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ __('dashboard.technician.location') }}</p>
                @if($techLat && $techLng && $techLat !== null && $techLng !== null)
                    <p class="text-base font-semibold text-gray-900 dark:text-white truncate">{{ $user->name ?? '' }}</p>
                @else
                    <p class="text-sm text-gray-400 italic">{{ __('dashboard.technician.no_location') }}</p>
                @endif
            </div>
            @if($techLat && $techLng && $techLat !== null && $techLng !== null)
                <span class="text-xs font-mono bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 px-2 py-1 rounded-md">
                    {{ number_format($techLat, 4) }}, {{ number_format($techLng, 4) }}
                </span>
            @endif
        </div>
    </div>
    
    {{-- Map Container --}}
    <div wire:ignore class="map-wrapper">
        {{-- Map Controls --}}
        <div class="map-controls">
            <button type="button" class="map-control-btn" id="fullscreen-btn-{{ $mapId }}" title="{{ __('dashboard.zone.fullscreen') ?? 'Fullscreen' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="expand-icon">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="collapse-icon" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 9V4.5M9 9H4.5M9 9L3.75 3.75M9 15v4.5M9 15H4.5M9 15l-5.25 5.25M15 9h4.5M15 9V4.5M15 9l5.25-5.25M15 15h4.5M15 15v4.5m0-4.5l5.25 5.25" />
                </svg>
            </button>
            <button type="button" class="map-control-btn" id="recenter-btn-{{ $mapId }}" title="{{ __('dashboard.zone.recenter') ?? 'Recenter' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 9V4.5M9 9H4.5M15 9h4.5M15 9V4.5M15 15v4.5M15 15h4.5M9 15H4.5M9 15v4.5" />
                </svg>
            </button>
        </div>
        
        <div 
            id="{{ $mapId }}"
            style="height: 100%; width: 100%;"
        ></div>
    </div>
    
    {{-- Legend --}}
    <div class="legend-bar">
        <span class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">{{ __('dashboard.zone.legend') ?? 'Legend' }}</span>
        @if($zone)
            <div class="legend-item">
                <span class="legend-dot zone"></span>
                <span>{{ __('dashboard.zone.area') ?? 'Service Zone' }}</span>
            </div>
        @endif
        @if($techLat && $techLng && $techLat !== null && $techLng !== null)
            <div class="legend-item">
                <span class="legend-dot technician"></span>
                <span>{{ __('dashboard.technician.singular') ?? 'Technician Location' }}</span>
            </div>
        @endif
    </div>
</div>

@script
<script>
(function() {
    const mapId = @js($mapId);
    const containerId = @js($containerId);
    const centerLat = @js($centerLat);
    const centerLng = @js($centerLng);
    const polygonCoords = @js($polygonCoords);
    const techLat = @js($techLat);
    const techLng = @js($techLng);
    const zoneName = @js($zone->name ?? '');
    const userName = @js($user->name ?? '');
    
    // Dynamically load Leaflet CSS if not already loaded
    function loadLeafletCSS() {
        if (!document.querySelector('link[href*="leaflet"]')) {
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            link.crossOrigin = '';
            document.head.appendChild(link);
        }
    }
    
    // Dynamically load Leaflet JS if not already loaded
    function loadLeafletJS(callback) {
        if (typeof L !== 'undefined') {
            callback();
            return;
        }
        
        if (document.querySelector('script[src*="leaflet.js"]')) {
            setTimeout(() => loadLeafletJS(callback), 100);
            return;
        }
        
        const script = document.createElement('script');
        script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
        script.crossOrigin = '';
        script.onload = callback;
        document.head.appendChild(script);
    }
    
    // Load CSS immediately
    loadLeafletCSS();
    
    let mapInstance = null;
    let polygon = null;
    let marker = null;
    let initAttempts = 0;
    const maxAttempts = 50;
    
    function isElementVisible(el) {
        if (!el) return false;
        const rect = el.getBoundingClientRect();
        return rect.width > 0 && rect.height > 0 && el.offsetParent !== null;
    }
    
    function fitMapBounds() {
        if (!mapInstance) return;
        
        mapInstance.invalidateSize();
        
        if (polygon && marker) {
            const group = new L.featureGroup([polygon, marker]);
            mapInstance.fitBounds(group.getBounds().pad(0.15));
        } else if (polygon) {
            mapInstance.fitBounds(polygon.getBounds().pad(0.15));
        } else if (marker) {
            mapInstance.setView([techLat, techLng], 13);
        }
    }
    
    function initMap() {
        initAttempts++;
        
        if (typeof L === 'undefined') {
            if (initAttempts < maxAttempts) {
                setTimeout(initMap, 150);
            }
            return;
        }
        
        const mapElement = document.getElementById(mapId);
        if (!mapElement) {
            if (initAttempts < maxAttempts) {
                setTimeout(initMap, 150);
            }
            return;
        }
        
        if (mapElement._leaflet_id) {
            if (mapInstance) {
                mapInstance.invalidateSize();
            }
            return;
        }
        
        if (!isElementVisible(mapElement)) {
            if (initAttempts < maxAttempts) {
                setTimeout(initMap, 150);
            }
            return;
        }
        
        try {
            mapInstance = L.map(mapId, {
                scrollWheelZoom: true,
                zoomControl: true,
                doubleClickZoom: true,
                boxZoom: true
            }).setView([centerLat, centerLng], 11);
            
            // Use a nicer tile layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                maxZoom: 19,
                subdomains: ['a', 'b', 'c']
            }).addTo(mapInstance);
            
            if (polygonCoords && polygonCoords.length > 0) {
                polygon = L.polygon(polygonCoords, {
                    color: '#3b82f6',
                    fillColor: '#60a5fa',
                    fillOpacity: 0.25,
                    weight: 3,
                    dashArray: '5, 5'
                }).addTo(mapInstance);
                
                if (zoneName) {
                    polygon.bindPopup('<div style="text-align:center;"><strong style="font-size:14px;">' + zoneName + '</strong><br><small style="color:#666;">Service Zone</small></div>');
                }
            }
            
            if (techLat && techLng && techLat !== null && techLng !== null && !isNaN(techLat) && !isNaN(techLng)) {
                const technicianIcon = L.divIcon({
                    html: `<div style="
                        width: 32px;
                        height: 32px;
                        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                        border: 3px solid white;
                        border-radius: 50% 50% 50% 0;
                        transform: rotate(-45deg);
                        box-shadow: 0 3px 10px rgba(0,0,0,0.3);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    "><div style="
                        width: 10px;
                        height: 10px;
                        background: white;
                        border-radius: 50%;
                        transform: rotate(45deg);
                    "></div></div>`,
                    className: 'custom-marker',
                    iconSize: [32, 32],
                    iconAnchor: [16, 32],
                    popupAnchor: [0, -32]
                });
                
                marker = L.marker([techLat, techLng], {icon: technicianIcon}).addTo(mapInstance);
                marker.bindPopup('<div style="text-align:center;"><strong style="font-size:14px;">' + userName + '</strong><br><small style="color:#666;">' + techLat.toFixed(6) + ', ' + techLng.toFixed(6) + '</small></div>');
            }
            
            // Setup controls
            setupControls();
            
            // Fit bounds with delay
            setTimeout(fitMapBounds, 100);
            setTimeout(fitMapBounds, 300);
            setTimeout(fitMapBounds, 600);
            
        } catch (error) {
            console.error('Map initialization error:', error);
        }
    }
    
    // Toggle fullscreen function - exposed globally for this instance
    window['toggleFullscreen_' + mapId] = function() {
        const container = document.getElementById(containerId);
        const fullscreenBtn = document.getElementById('fullscreen-btn-' + mapId);
        
        if (!container || !fullscreenBtn) return;
        
        const expandIcon = fullscreenBtn.querySelector('.expand-icon');
        const collapseIcon = fullscreenBtn.querySelector('.collapse-icon');
        
        container.classList.toggle('fullscreen');
        
        if (container.classList.contains('fullscreen')) {
            if (expandIcon) expandIcon.style.display = 'none';
            if (collapseIcon) collapseIcon.style.display = 'block';
            document.body.style.overflow = 'hidden';
        } else {
            if (expandIcon) expandIcon.style.display = 'block';
            if (collapseIcon) collapseIcon.style.display = 'none';
            document.body.style.overflow = '';
        }
        
        setTimeout(fitMapBounds, 100);
        setTimeout(fitMapBounds, 300);
    };
    
    // Recenter function
    window['recenterMap_' + mapId] = function() {
        fitMapBounds();
    };
    
    function setupControls() {
        const container = document.getElementById(containerId);
        const fullscreenBtn = document.getElementById('fullscreen-btn-' + mapId);
        const recenterBtn = document.getElementById('recenter-btn-' + mapId);
        
        if (fullscreenBtn && !fullscreenBtn.hasAttribute('data-initialized')) {
            fullscreenBtn.setAttribute('data-initialized', 'true');
            fullscreenBtn.onclick = function(e) {
                e.preventDefault();
                e.stopPropagation();
                window['toggleFullscreen_' + mapId]();
            };
        }
        
        if (recenterBtn && !recenterBtn.hasAttribute('data-initialized')) {
            recenterBtn.setAttribute('data-initialized', 'true');
            recenterBtn.onclick = function(e) {
                e.preventDefault();
                e.stopPropagation();
                window['recenterMap_' + mapId]();
            };
        }
        
        // ESC key to exit fullscreen (only add once)
        if (!window['escHandler_' + mapId]) {
            window['escHandler_' + mapId] = function(e) {
                if (e.key === 'Escape' && container && container.classList.contains('fullscreen')) {
                    window['toggleFullscreen_' + mapId]();
                }
            };
            document.addEventListener('keydown', window['escHandler_' + mapId]);
        }
    }
    
    // Setup controls immediately
    setupControls();
    
    function setupObserver() {
        const mapElement = document.getElementById(mapId);
        if (!mapElement) {
            setTimeout(setupObserver, 100);
            return;
        }
        
        let container = mapElement.closest('.fi-modal') || mapElement.closest('.fi-section') || mapElement.parentElement;
        
        if (container) {
            const observer = new MutationObserver(function(mutations) {
                if (isElementVisible(mapElement)) {
                    initMap();
                }
            });
            
            observer.observe(container, {
                attributes: true,
                childList: true,
                subtree: true,
                attributeFilter: ['class', 'style']
            });
        }
    }
    
    function startInitialization() {
        loadLeafletJS(function() {
            initMap();
            setupObserver();
        });
    }
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startInitialization);
    } else {
        startInitialization();
    }
    
    document.addEventListener('livewire:navigated', function() {
        loadLeafletJS(initMap);
    });
    document.addEventListener('livewire:initialized', function() {
        loadLeafletJS(initMap);
    });
    
    document.addEventListener('click', function(e) {
        if (e.target.closest('.fi-section-header')) {
            setTimeout(function() {
                loadLeafletJS(initMap);
            }, 300);
        }
    });
})();
</script>
@endscript
