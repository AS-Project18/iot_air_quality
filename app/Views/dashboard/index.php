<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-badge.baik {
        background: #dcfce7;
        color: #15803d;
    }

    .status-badge.sedang {
        background: #fef3c7;
        color: #b45309;
    }

    .status-badge.buruk {
        background: #fed7aa;
        color: #92400e;
    }

    .status-badge.berbahaya {
        background: #fecaca;
        color: #7f1d1d;
    }

    .chart-container {
        position: relative;
        height: 300px;
        margin-bottom: 1rem;
    }

    .sensor-value {
        font-size: 1.5rem;
        font-weight: 700;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
    }

    .empty-state i {
        font-size: 3rem;
        opacity: 0.2;
        margin-bottom: 1rem;
        display: block;
    }

    .data-row {
        font-size: 0.875rem;
    }

    .sensor-card {
        position: relative;
        overflow: hidden;
        transition: all 0.2s ease;
    }

    .sensor-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: currentColor;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .sensor-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .sensor-card:hover::before {
        opacity: 0.6;
    }

    .sensor-card.pm25 {
        color: #3b82f6;
    }

    .sensor-card.co {
        color: #f59e0b;
    }

    .sensor-card.eco2 {
        color: #8b5cf6;
    }

    .sensor-card.tvoc {
        color: #f97316;
    }

    .sensor-card.temp {
        color: #10b981;
    }

    .sensor-card.humidity {
        color: #7c3aed;
    }

    .sensor-status-badge {
        display: inline-block;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 0.65rem;
        font-weight: 600;
        margin-top: 4px;
    }

    .alert-item {
        border-left: 3px solid;
        transition: all 0.2s ease;
    }

    .alert-item.sedang {
        border-left-color: #b45309;
    }

    .alert-item.buruk {
        border-left-color: #ea580c;
    }

    .alert-item.berbahaya {
        border-left-color: #dc2626;
    }

    .btn-mark-read {
        padding: 2px 8px;
        font-size: 0.7rem;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .btn-mark-read:hover {
        transform: scale(1.05);
    }
</style>

<!-- Header -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden"
            style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
            <div class="card-body p-4" style="color: #fff;">
                <div class="row align-items-center g-3">
                    <div class="col-auto">
                        <div style="width:56px;height:56px;background:rgba(255,255,255,.15);
                                    border-radius:14px;display:flex;align-items:center;
                                    justify-content:center;">
                            <i class="bi bi-wind fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <h5 class="mb-0 fw-bold" id="heroStatusText">Menunggu Data</h5>
                        <p class="mb-1 opacity-75" style="font-size:.8rem;" id="heroSubtitle">Belum ada data sensor masuk</p>
                        <p class="mb-0 opacity-75" style="font-size:.8rem;" id="heroUpdatedAt">-</p>
                    </div>
                    <div class="col-auto">
                        <div id="heroStatusBadge" class="status-badge baik">
                            <span class="dot" style="width:8px;height:8px;background:currentColor;border-radius:50%;"></span>
                            <span>Baik</span>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-auto">
                        <small class="opacity-75">
                            <i class="bi bi-lightning-charge me-1"></i>
                            Device: <span id="heroDeviceInfo" class="fw-semibold">-</span>
                        </small>
                    </div>
                    <div class="col-auto">
                        <small class="opacity-75">
                            <i class="bi bi-activity me-1"></i>
                            Parameter Dominan: <span id="heroDominantParameter" class="fw-semibold">-</span>
                        </small>
                    </div>
                    <div class="col-auto">
                        <small class="opacity-75">
                            <i class="bi bi-graph-up me-1"></i>
                            Score: <span id="heroScoreText" class="fw-semibold">-</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sensor Cards Grid -->
<div class="row g-3 mb-4" id="sensor-cards">
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 sensor-card pm25">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div style="flex:1;">
                        <p class="text-muted mb-1" style="font-size:.75rem;">PM2.5</p>
                        <div class="sensor-value" id="pm25Value">-</div>
                        <p class="text-muted mt-1 mb-0" style="font-size:.75rem;">µg/m³</p>
                    </div>
                    <i class="bi bi-moisture fs-4 text-primary opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 sensor-card co">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div style="flex:1;">
                        <p class="text-muted mb-1" style="font-size:.75rem;">CO</p>
                        <div class="sensor-value" id="coValue">-</div>
                        <p class="text-muted mt-1 mb-0" style="font-size:.75rem;">ppm</p>
                    </div>
                    <i class="bi bi-cloud-haze2-fill fs-4 text-warning opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 sensor-card eco2">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div style="flex:1;">
                        <p class="text-muted mb-1" style="font-size:.75rem;">eCO2</p>
                        <div class="sensor-value" id="eco2Value">-</div>
                        <p class="text-muted mt-1 mb-0" style="font-size:.75rem;">ppm</p>
                    </div>
                    <i class="bi bi-wind fs-4 opacity-50" style="color:#8b5cf6;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 sensor-card tvoc">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div style="flex:1;">
                        <p class="text-muted mb-1" style="font-size:.75rem;">TVOC</p>
                        <div class="sensor-value" id="tvocValue">-</div>
                        <p class="text-muted mt-1 mb-0" style="font-size:.75rem;">ppb</p>
                    </div>
                    <i class="bi bi-cloud-fill fs-4 opacity-50" style="color:#f97316;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 sensor-card temp">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div style="flex:1;">
                        <p class="text-muted mb-1" style="font-size:.75rem;">Suhu</p>
                        <div class="sensor-value" id="temperatureValue">-</div>
                        <p class="text-muted mt-1 mb-0" style="font-size:.75rem;">°C</p>
                    </div>
                    <i class="bi bi-thermometer-half fs-4 text-success opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 sensor-card humidity">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div style="flex:1;">
                        <p class="text-muted mb-1" style="font-size:.75rem;">Kelembaban</p>
                        <div class="sensor-value" id="humidityValue">-</div>
                        <p class="text-muted mt-1 mb-0" style="font-size:.75rem;">%</p>
                    </div>
                    <i class="bi bi-droplet-fill fs-4 opacity-50" style="color:#7c3aed;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-3">
                <p class="text-muted mb-2" style="font-size:.75rem;">Status Perangkat</p>
                <div id="deviceStatusSummary" class="fw-bold">-</div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-3">
                <p class="text-muted mb-2" style="font-size:.75rem;">Alert Aktif</p>
                <div id="alertActiveCount" class="fw-bold" style="font-size:1.5rem;">0</div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-3">
                <p class="text-muted mb-2" style="font-size:.75rem;">Air Quality Score</p>
                <div id="airQualityScore" class="fw-bold" style="font-size:1.5rem;">-</div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-3">
                <p class="text-muted mb-2" style="font-size:.75rem;">Last Update</p>
                <div id="lastUpdate" class="fw-bold" style="font-size:0.85rem;">-</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3">PM2.5 & CO</h6>
                <div class="chart-container">
                    <canvas id="chart-pm25-co"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3">eCO2 & TVOC</h6>
                <div class="chart-container">
                    <canvas id="chart-eco2-tvoc"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Data Table -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3">Data Terbaru (10)</h6>
                <div id="recent-data-container">
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p class="text-muted">Belum ada data</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Active Alerts -->
<div class="row g-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Alert Aktif
                    </h6>
                    <button class="btn btn-sm btn-outline-secondary" onclick="markAllAlertRead()" title="Tandai semua alert sebagai dibaca">
                        <i class="bi bi-check2-all me-1"></i>Tandai semua dibaca
                    </button>
                </div>
                <div id="alerts-container">
                    <div class="empty-state py-4">
                        <i class="bi bi-check-circle"></i>
                        <p class="text-muted">Tidak ada alert aktif</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
    let chartPm25Co = null;
    let chartEco2Tvoc = null;
    let historicalData = [];
    let recentReadings = [];
    let alerts = [];
    let devices = [];

    function warnMissingElement(id) {
        console.warn(`Dashboard: elemen dengan id "${id}" tidak ditemukan`);
    }

    function getById(id) {
        const el = document.getElementById(id);
        if (!el) {
            warnMissingElement(id);
            return null;
        }
        return el;
    }

    function setText(id, value) {
        const el = document.getElementById(id);
        if (el) {
            el.textContent = value;
            return;
        }
        warnMissingElement(id);
    }

    function setHtml(id, value) {
        const el = document.getElementById(id);
        if (el) {
            el.innerHTML = value;
            return;
        }
        warnMissingElement(id);
    }

    function setClass(id, value) {
        const el = document.getElementById(id);
        if (el) {
            el.className = value;
            return;
        }
        warnMissingElement(id);
    }

    function formatValue(val) {
        if (val === null || val === undefined || val === '-') return '-';
        const num = parseFloat(val);
        if (isNaN(num)) return '-';
        return parseFloat(num.toFixed(2)).toString();
    }

    function getStatusClass(status) {
        const validStatuses = ['baik', 'sedang', 'buruk', 'berbahaya'];
        return validStatuses.includes(status) ? status : 'baik';
    }

    async function fetchLatest() {
        try {
            const res = await fetch('/api/readings/latest');
            if (!res.ok) {
                console.error('API latest error: HTTP ' + res.status);
                updateSensorCards(null);
                return;
            }
            const json = await res.json();
            if (!json.status || !json.data) {
                console.warn('API latest: data kosong', json);
                updateSensorCards(null);
                return;
            }
            updateSensorCards(json.data);
        } catch (e) {
            console.error('Error fetching latest - ' + e.message, e);
            updateSensorCards(null);
        }
    }

    function updateHero(data, statusText, subtitle) {
        const badgeStatus = getStatusClass(statusText ? String(statusText).toLowerCase() : 'baik');
        setClass('heroStatusBadge', `status-badge ${badgeStatus}`);
        setHtml('heroStatusBadge', `<span class="dot" style="width:8px;height:8px;background:currentColor;border-radius:50%;"></span><span>${statusText || 'Menunggu Data'}</span>`);

        setText('heroStatusText', statusText || 'Menunggu Data');
        setText('heroSubtitle', subtitle || 'Belum ada data sensor masuk');

        if (!data) {
            setText('heroDeviceInfo', '-');
            setText('heroDominantParameter', '-');
            setText('heroScoreText', '-');
            setText('heroUpdatedAt', '-');
            return;
        }

        const deviceInfo = (data.device_name && data.room_name) ?
            `${data.device_name} - ${data.room_name}` :
            '-';
        setText('heroDeviceInfo', deviceInfo);
        setText('heroDominantParameter', data.dominant_parameter ? String(data.dominant_parameter).toUpperCase() : '-');

        if (data.air_quality_score !== null && data.air_quality_score !== undefined && !Number.isNaN(parseFloat(data.air_quality_score))) {
            setText('heroScoreText', parseFloat(data.air_quality_score).toFixed(1));
        } else {
            setText('heroScoreText', '-');
        }

        if (data.created_at) {
            const date = new Date(data.created_at);
            setText('heroUpdatedAt', date.toLocaleString('id-ID'));
        } else {
            setText('heroUpdatedAt', '-');
        }
    }

    function updateSensorCards(data) {
        if (!data) {
            setText('pm25Value', '-');
            setText('coValue', '-');
            setText('eco2Value', '-');
            setText('tvocValue', '-');
            setText('temperatureValue', '-');
            setText('humidityValue', '-');
            setText('airQualityScore', '-');
            setText('lastUpdate', '-');
            updateHero(null, 'Menunggu Data', 'Belum ada data sensor masuk');
            return;
        }

        setText('pm25Value', formatValue(data.pm25));
        setText('coValue', formatValue(data.co));
        setText('eco2Value', formatValue(data.eco2));
        setText('tvocValue', formatValue(data.tvoc));
        setText('temperatureValue', formatValue(data.temperature));
        setText('humidityValue', formatValue(data.humidity));

        if (data.air_quality_score !== null && data.air_quality_score !== undefined && !Number.isNaN(parseFloat(data.air_quality_score))) {
            setText('airQualityScore', parseFloat(data.air_quality_score).toFixed(1));
        } else {
            setText('airQualityScore', '-');
        }

        if (data.created_at) {
            const date = new Date(data.created_at);
            setText('lastUpdate', date.toLocaleTimeString('id-ID'));
            const recommendation = data.recommendation || 'Update tersedia';
            updateHero(data, data.air_quality_status || 'baik', `Update: ${date.toLocaleString('id-ID')} - ${recommendation}`);
            return;
        }

        setText('lastUpdate', '-');
        updateHero(data, data.air_quality_status || 'baik', 'Belum ada data sensor masuk');
    }

    async function fetchHistory() {
        try {
            const res = await fetch('/api/readings/history');
            if (!res.ok) {
                console.error('API history error: HTTP ' + res.status);
                historicalData = [];
                return;
            }
            const json = await res.json();
            if (!json.status || !Array.isArray(json.data) || json.data.length === 0) {
                console.warn('API history: data kosong', json);
                historicalData = [];
                updateCharts();
                return;
            }
            historicalData = json.data;
            updateCharts();
        } catch (e) {
            console.error('Error fetching history - ' + e.message, e);
            historicalData = [];
        }
    }

    function updateCharts() {
        if (historicalData.length === 0) return;

        const labels = historicalData.map(d => {
            const date = new Date(d.created_at);
            return date.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
        });

        const pm25 = historicalData.map(d => parseFloat(d.pm25) || 0);
        const co = historicalData.map(d => parseFloat(d.co) || 0);
        const eco2 = historicalData.map(d => parseFloat(d.eco2) || 0);
        const tvoc = historicalData.map(d => parseFloat(d.tvoc) || 0);

        const pm25Canvas = getById('chart-pm25-co');
        const eco2Canvas = getById('chart-eco2-tvoc');
        if (!pm25Canvas || !eco2Canvas) {
            return;
        }

        const ctxPm25 = pm25Canvas.getContext('2d');
        if (chartPm25Co) chartPm25Co.destroy();

        chartPm25Co = new Chart(ctxPm25, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                        label: 'PM2.5 (µg/m³)',
                        data: pm25,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59,130,246,0.05)',
                        tension: 0.4
                    },
                    {
                        label: 'CO (ppm)',
                        data: co,
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245,158,11,0.05)',
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        const ctxEco2 = eco2Canvas.getContext('2d');
        if (chartEco2Tvoc) chartEco2Tvoc.destroy();

        chartEco2Tvoc = new Chart(ctxEco2, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                        label: 'eCO2 (ppm)',
                        data: eco2,
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139,92,246,0.05)',
                        tension: 0.4
                    },
                    {
                        label: 'TVOC (ppb)',
                        data: tvoc,
                        borderColor: '#ec4899',
                        backgroundColor: 'rgba(236,72,153,0.05)',
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    async function fetchRecent() {
        try {
            const res = await fetch('/api/readings/recent');
            if (!res.ok) {
                console.error('API recent error: HTTP ' + res.status);
                recentReadings = [];
                updateRecentTable();
                return;
            }
            const json = await res.json();
            if (!json.status || !Array.isArray(json.data) || json.data.length === 0) {
                console.warn('API recent: data kosong', json);
                recentReadings = [];
                updateRecentTable();
                return;
            }
            recentReadings = json.data.slice(0, 10);
            updateRecentTable();
        } catch (e) {
            console.error('Error fetching recent - ' + e.message, e);
            recentReadings = [];
            updateRecentTable();
        }
    }

    function updateRecentTable() {
        const container = getById('recent-data-container');
        if (!container) {
            return;
        }

        if (recentReadings.length === 0) {
            container.innerHTML = '<div class="empty-state"><i class="bi bi-inbox"></i><p class="text-muted">Belum ada data</p></div>';
            return;
        }

        let html = '<div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th style="font-size:.8rem;">Waktu</th><th style="font-size:.8rem;">PM2.5</th><th style="font-size:.8rem;">CO</th><th style="font-size:.8rem;">eCO2</th><th style="font-size:.8rem;">TVOC</th><th style="font-size:.8rem;">Suhu</th><th style="font-size:.8rem;">RH</th><th style="font-size:.8rem;">Status</th></tr></thead><tbody>';

        recentReadings.forEach(d => {
            const date = new Date(d.created_at);
            const time = date.toLocaleTimeString('id-ID');
            const status = getStatusClass(d.air_quality_status);
            html += `<tr class="data-row"><td>${time}</td><td>${formatValue(d.pm25)}</td><td>${formatValue(d.co)}</td><td>${formatValue(d.eco2)}</td><td>${formatValue(d.tvoc)}</td><td>${formatValue(d.temperature)}</td><td>${formatValue(d.humidity)}</td><td><span class="status-badge ${status}">${status}</span></td></tr>`;
        });

        html += '</tbody></table></div>';
        container.innerHTML = html;
    }

    async function fetchAlerts() {
        try {
            const res = await fetch('/api/alerts?unread=1');
            if (!res.ok) {
                console.error('API alerts error: HTTP ' + res.status);
                alerts = [];
                updateAlertsPanel();
                return;
            }
            const json = await res.json();
            alerts = (json.status && json.data && Array.isArray(json.data)) ? json.data.slice(0, 10) : [];
            updateAlertsPanel();
        } catch (e) {
            console.error('Error fetching alerts - ' + e.message, e);
            alerts = [];
            updateAlertsPanel();
        }
    }

    function updateAlertCount() {
        setText('alertActiveCount', String(alerts.length));
    }

    function updateAlertsPanel() {
        const container = getById('alerts-container');
        if (!container) {
            return;
        }

        updateAlertCount();

        if (alerts.length === 0) {
            container.innerHTML = '<div class="empty-state py-4"><i class="bi bi-check-circle"></i><p class="text-muted">Tidak ada alert aktif</p></div>';
            return;
        }

        let html = '';
        alerts.forEach(a => {
            const date = new Date(a.created_at);
            const levelClass = getStatusClass(a.level);
            html += `<div class="alert mb-2 py-3 px-3 alert-item ${levelClass}" data-alert-id="${a.id}">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div style="flex: 1;">
                        <strong style="font-size:.85rem;">${a.device_name} - ${a.parameter.toUpperCase()}</strong>
                        <p class="mb-1 mt-1" style="font-size:.8rem;">${a.message}</p>
                        <small class="text-muted">${date.toLocaleString('id-ID')}</small>
                    </div>
                    <div class="d-flex gap-2 align-items-start">
                        <span class="status-badge ${levelClass}">${a.level}</span>
                        <button class="btn btn-sm btn-outline-secondary btn-mark-read" onclick="markAlertAsRead(${a.id})" title="Tandai sebagai dibaca">
                            <i class="bi bi-check2"></i>
                        </button>
                    </div>
                </div>
            </div>`;
        });
        container.innerHTML = html;
    }

    async function markAlertAsRead(alertId) {
        try {
            const res = await fetch(`/api/alerts/mark-read/${alertId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });
            if (!res.ok) {
                console.error('Mark read error: HTTP ' + res.status);
                return;
            }
            const json = await res.json();
            if (json.status) {
                fetchAlerts();
            }
        } catch (e) {
            console.error('Error marking alert read - ' + e.message, e);
        }
    }

    async function markAllAlertRead() {
        try {
            const res = await fetch('/api/alerts/mark-all-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });
            if (!res.ok) {
                console.error('Mark all read error: HTTP ' + res.status);
                return;
            }
            const json = await res.json();
            if (json.status) {
                fetchAlerts();
            }
        } catch (e) {
            console.error('Error marking all alerts read - ' + e.message, e);
        }
    }

    async function fetchDevices() {
        try {
            const res = await fetch('/api/devices/status');
            if (!res.ok) {
                console.error('API devices error: HTTP ' + res.status);
                devices = [];
                updateDeviceStatus();
                return;
            }
            const json = await res.json();
            devices = (json.status && json.data && Array.isArray(json.data)) ? json.data : [];
            updateDeviceStatus();
        } catch (e) {
            console.error('Error fetching devices - ' + e.message, e);
            devices = [];
            updateDeviceStatus();
        }
    }

    function updateDeviceStatus() {
        const onlineCount = devices.filter(d => d.connection_status === 'online').length;
        const totalCount = devices.length;
        setText('deviceStatusSummary', `${onlineCount}/${totalCount} Online`);

        const statusEl = document.getElementById('deviceStatusSummary');
        if (!statusEl) {
            warnMissingElement('deviceStatusSummary');
            return;
        }
        statusEl.style.color = onlineCount > 0 ? '#16a34a' : '#dc2626';
    }

    function startAutoRefresh() {
        fetchLatest();
        fetchHistory();
        fetchRecent();
        fetchAlerts();
        fetchDevices();

        setInterval(() => {
            fetchLatest();
            fetchRecent();
            fetchAlerts();
            fetchDevices();
        }, 5000);

        setInterval(() => {
            fetchHistory();
        }, 30000);
    }

    document.addEventListener('DOMContentLoaded', startAutoRefresh);
</script>

<?= $this->endSection() ?>