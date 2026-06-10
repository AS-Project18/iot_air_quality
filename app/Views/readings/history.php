<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .page-subtitle {
        color: #64748b;
        font-size: 0.9rem;
        margin-bottom: 0;
    }

    .card-soft {
        border: 0;
        border-radius: 0.9rem;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
    }

    .chart-wrap {
        position: relative;
        height: 290px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: capitalize;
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
        color: #c2410c;
    }

    .status-badge.berbahaya {
        background: #fee2e2;
        color: #b91c1c;
    }

    .empty-state {
        text-align: center;
        padding: 2.5rem 1rem;
        color: #64748b;
    }

    .empty-state i {
        display: block;
        font-size: 2.4rem;
        opacity: 0.25;
        margin-bottom: 0.6rem;
    }

    .table thead th {
        font-size: 0.78rem;
        color: #334155;
        white-space: nowrap;
    }

    .table tbody td {
        font-size: 0.82rem;
        vertical-align: middle;
        white-space: nowrap;
    }
</style>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-1">Histori Data Sensor</h5>
        <p class="page-subtitle">Riwayat pembacaan kualitas udara berdasarkan waktu.</p>
    </div>
</div>

<div class="card card-soft mb-3">
    <div class="card-body p-3 p-md-4">
        <div class="row g-3 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label for="filterDevice" class="form-label fw-semibold">Perangkat</label>
                <select id="filterDevice" class="form-select">
                    <option value="">Semua Perangkat</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label for="filterStartDate" class="form-label fw-semibold">Tanggal Mulai</label>
                <input id="filterStartDate" type="date" class="form-control">
            </div>
            <div class="col-lg-3 col-md-6">
                <label for="filterEndDate" class="form-label fw-semibold">Tanggal Akhir</label>
                <input id="filterEndDate" type="date" class="form-control">
            </div>
            <div class="col-lg-2 col-md-6">
                <div class="d-grid gap-2">
                    <button id="btnApplyFilter" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>Terapkan Filter
                    </button>
                    <button id="btnResetFilter" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
            <div class="col-12 d-flex justify-content-end">
                <button id="btnExportCsv" class="btn btn-success btn-sm">
                    <i class="bi bi-download me-1"></i>Export CSV
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-xl-4">
        <div class="card card-soft h-100">
            <div class="card-body p-3 p-md-4">
                <h6 class="fw-semibold mb-3">PM2.5 dan CO</h6>
                <div class="chart-wrap">
                    <canvas id="chartPm25Co"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card card-soft h-100">
            <div class="card-body p-3 p-md-4">
                <h6 class="fw-semibold mb-3">eCO2 dan TVOC</h6>
                <div class="chart-wrap">
                    <canvas id="chartEco2Tvoc"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card card-soft h-100">
            <div class="card-body p-3 p-md-4">
                <h6 class="fw-semibold mb-3">Suhu dan Kelembaban</h6>
                <div class="chart-wrap">
                    <canvas id="chartTempHumidity"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-soft">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-semibold mb-0">Tabel Histori</h6>
            <small id="historyCountInfo" class="text-muted">0 data</small>
        </div>
        <div id="historyTableContainer" class="empty-state">
            <i class="bi bi-inbox"></i>
            <div>Belum ada data histori.</div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let chartPm25Co = null;
    let chartEco2Tvoc = null;
    let chartTempHumidity = null;
    let displayedHistoryRows = [];

    function getStatusClass(status) {
        const value = String(status || '').toLowerCase();
        if (value === 'sedang' || value === 'buruk' || value === 'berbahaya') {
            return value;
        }
        return 'baik';
    }

    function formatValue(value) {
        if (value === null || value === undefined || value === '') {
            return '-';
        }
        const num = parseFloat(value);
        if (Number.isNaN(num)) {
            return '-';
        }
        return parseFloat(num.toFixed(2)).toString();
    }

    function escapeCsv(raw) {
        const text = String(raw ?? '');
        if (text.includes(',') || text.includes('"') || text.includes('\n')) {
            return '"' + text.replace(/"/g, '""') + '"';
        }
        return text;
    }

    function buildHistoryQuery() {
        const deviceId = document.getElementById('filterDevice')?.value || '';
        const startDate = document.getElementById('filterStartDate')?.value || '';
        const endDate = document.getElementById('filterEndDate')?.value || '';

        const query = new URLSearchParams();

        if (deviceId) {
            query.set('device_id', deviceId);
        }

        if (startDate && endDate) {
            query.set('start_date', startDate);
            query.set('end_date', endDate);
        }

        return query.toString();
    }

    async function fetchDevices() {
        const deviceSelect = document.getElementById('filterDevice');
        if (!deviceSelect) {
            console.warn('History page: elemen filterDevice tidak ditemukan');
            return;
        }

        try {
            const res = await fetch('/api/devices/status');
            if (!res.ok) {
                console.error('History page: API devices/status gagal, HTTP ' + res.status);
                return;
            }

            const json = await res.json();
            const devices = (json && json.status && Array.isArray(json.data)) ? json.data : [];

            deviceSelect.innerHTML = '<option value="">Semua Perangkat</option>';

            devices.forEach((device) => {
                const opt = document.createElement('option');
                opt.value = String(device.id ?? '');
                const code = device.device_code || '-';
                const room = device.room_name || '-';
                opt.textContent = `${code} - ${room}`;
                deviceSelect.appendChild(opt);
            });
        } catch (error) {
            console.error('History page: error fetch devices/status - ' + error.message, error);
        }
    }

    async function fetchHistoryData() {
        const query = buildHistoryQuery();
        const url = query ? `/api/readings/history?${query}` : '/api/readings/history';

        try {
            const res = await fetch(url);
            if (!res.ok) {
                console.error('History page: API readings/history gagal, HTTP ' + res.status);
                displayedHistoryRows = [];
                renderHistoryTable();
                renderCharts();
                return;
            }

            const json = await res.json();
            if (!json || !json.status || !Array.isArray(json.data)) {
                console.error('History page: format respons readings/history tidak valid', json);
                displayedHistoryRows = [];
                renderHistoryTable();
                renderCharts();
                return;
            }

            displayedHistoryRows = json.data;
            renderHistoryTable();
            renderCharts();
        } catch (error) {
            console.error('History page: error fetch readings/history - ' + error.message, error);
            displayedHistoryRows = [];
            renderHistoryTable();
            renderCharts();
        }
    }

    function renderHistoryTable() {
        const container = document.getElementById('historyTableContainer');
        const countInfo = document.getElementById('historyCountInfo');

        if (!container || !countInfo) {
            console.warn('History page: elemen tabel histori tidak ditemukan');
            return;
        }

        countInfo.textContent = `${displayedHistoryRows.length} data`;

        if (!Array.isArray(displayedHistoryRows) || displayedHistoryRows.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <div>Tidak ada data histori untuk filter saat ini.</div>
                </div>
            `;
            return;
        }

        let html = `
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Device</th>
                            <th>Ruangan</th>
                            <th>PM2.5</th>
                            <th>CO</th>
                            <th>eCO2</th>
                            <th>TVOC</th>
                            <th>Suhu</th>
                            <th>Kelembaban</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        displayedHistoryRows.forEach((row) => {
            const time = row.created_at ? new Date(row.created_at).toLocaleString('id-ID') : '-';
            const statusClass = getStatusClass(row.air_quality_status);
            const statusText = row.air_quality_status || 'baik';

            html += `
                <tr>
                    <td>${time}</td>
                    <td>${row.device_code || '-'}</td>
                    <td>${row.room_name || '-'}</td>
                    <td>${formatValue(row.pm25)}</td>
                    <td>${formatValue(row.co)}</td>
                    <td>${formatValue(row.eco2)}</td>
                    <td>${formatValue(row.tvoc)}</td>
                    <td>${formatValue(row.temperature)}</td>
                    <td>${formatValue(row.humidity)}</td>
                    <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                </tr>
            `;
        });

        html += '</tbody></table></div>';
        container.innerHTML = html;
    }

    function renderCharts() {
        const pm25CoCanvas = document.getElementById('chartPm25Co');
        const eco2TvocCanvas = document.getElementById('chartEco2Tvoc');
        const tempHumCanvas = document.getElementById('chartTempHumidity');

        if (!pm25CoCanvas || !eco2TvocCanvas || !tempHumCanvas) {
            console.warn('History page: elemen canvas chart tidak ditemukan');
            return;
        }

        if (chartPm25Co) chartPm25Co.destroy();
        if (chartEco2Tvoc) chartEco2Tvoc.destroy();
        if (chartTempHumidity) chartTempHumidity.destroy();

        if (!Array.isArray(displayedHistoryRows) || displayedHistoryRows.length === 0) {
            return;
        }

        const labels = displayedHistoryRows.map((row) => {
            if (!row.created_at) return '-';
            return new Date(row.created_at).toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
        });

        const pm25Data = displayedHistoryRows.map((row) => parseFloat(row.pm25) || 0);
        const coData = displayedHistoryRows.map((row) => parseFloat(row.co) || 0);
        const eco2Data = displayedHistoryRows.map((row) => parseFloat(row.eco2) || 0);
        const tvocData = displayedHistoryRows.map((row) => parseFloat(row.tvoc) || 0);
        const temperatureData = displayedHistoryRows.map((row) => parseFloat(row.temperature) || 0);
        const humidityData = displayedHistoryRows.map((row) => parseFloat(row.humidity) || 0);

        chartPm25Co = new Chart(pm25CoCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels,
                datasets: [{
                        label: 'PM2.5 (µg/m³)',
                        data: pm25Data,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37,99,235,0.1)',
                        tension: 0.35,
                        fill: false
                    },
                    {
                        label: 'CO (ppm)',
                        data: coData,
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245,158,11,0.1)',
                        tension: 0.35,
                        fill: false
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

        chartEco2Tvoc = new Chart(eco2TvocCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels,
                datasets: [{
                        label: 'eCO2 (ppm)',
                        data: eco2Data,
                        borderColor: '#7c3aed',
                        backgroundColor: 'rgba(124,58,237,0.1)',
                        tension: 0.35,
                        fill: false
                    },
                    {
                        label: 'TVOC (ppb)',
                        data: tvocData,
                        borderColor: '#ec4899',
                        backgroundColor: 'rgba(236,72,153,0.1)',
                        tension: 0.35,
                        fill: false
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

        chartTempHumidity = new Chart(tempHumCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels,
                datasets: [{
                        label: 'Suhu (°C)',
                        data: temperatureData,
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22,163,74,0.1)',
                        tension: 0.35,
                        fill: false
                    },
                    {
                        label: 'Kelembaban (%)',
                        data: humidityData,
                        borderColor: '#0ea5e9',
                        backgroundColor: 'rgba(14,165,233,0.1)',
                        tension: 0.35,
                        fill: false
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

    function exportCurrentDataAsCsv() {
        if (!Array.isArray(displayedHistoryRows) || displayedHistoryRows.length === 0) {
            alert('Tidak ada data untuk diexport.');
            return;
        }

        const headers = [
            'Waktu',
            'Device',
            'Ruangan',
            'PM2.5',
            'CO',
            'eCO2',
            'TVOC',
            'Suhu',
            'Kelembaban',
            'Status'
        ];

        const lines = [headers.join(',')];

        displayedHistoryRows.forEach((row) => {
            const line = [
                row.created_at ? new Date(row.created_at).toLocaleString('id-ID') : '-',
                row.device_code || '-',
                row.room_name || '-',
                formatValue(row.pm25),
                formatValue(row.co),
                formatValue(row.eco2),
                formatValue(row.tvoc),
                formatValue(row.temperature),
                formatValue(row.humidity),
                row.air_quality_status || 'baik'
            ].map(escapeCsv).join(',');

            lines.push(line);
        });

        const csvContent = '\uFEFF' + lines.join('\n');
        const blob = new Blob([csvContent], {
            type: 'text/csv;charset=utf-8;'
        });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.setAttribute('download', 'histori-kualitas-udara.csv');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }

    function bindEvents() {
        const btnApply = document.getElementById('btnApplyFilter');
        const btnReset = document.getElementById('btnResetFilter');
        const btnExport = document.getElementById('btnExportCsv');

        if (!btnApply || !btnReset || !btnExport) {
            console.warn('History page: tombol aksi filter/export tidak lengkap');
            return;
        }

        btnApply.addEventListener('click', () => {
            fetchHistoryData();
        });

        btnReset.addEventListener('click', () => {
            const device = document.getElementById('filterDevice');
            const startDate = document.getElementById('filterStartDate');
            const endDate = document.getElementById('filterEndDate');

            if (device) device.value = '';
            if (startDate) startDate.value = '';
            if (endDate) endDate.value = '';

            fetchHistoryData();
        });

        btnExport.addEventListener('click', exportCurrentDataAsCsv);
    }

    document.addEventListener('DOMContentLoaded', async () => {
        bindEvents();
        await fetchDevices();
        await fetchHistoryData();
    });
</script>
<?= $this->endSection() ?>