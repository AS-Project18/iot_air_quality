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

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .level-sedang {
        background: #fef3c7;
        color: #b45309;
    }

    .level-buruk {
        background: #fed7aa;
        color: #c2410c;
    }

    .level-berbahaya {
        background: #fee2e2;
        color: #b91c1c;
    }

    .read-unread {
        background: #fee2e2;
        color: #b91c1c;
    }

    .read-done {
        background: #dcfce7;
        color: #15803d;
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
        vertical-align: top;
        white-space: nowrap;
    }

    .text-wrap-soft {
        white-space: normal;
        min-width: 220px;
    }
</style>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-1">Peringatan / Alert</h5>
        <p class="page-subtitle">Daftar peringatan kualitas udara dari perangkat IoT.</p>
    </div>
</div>

<div class="card card-soft mb-3">
    <div class="card-body p-3 p-md-4">
        <div class="row g-3 align-items-end">
            <div class="col-lg-3 col-md-6">
                <label for="filterDeviceId" class="form-label fw-semibold">Perangkat</label>
                <select id="filterDeviceId" class="form-select">
                    <option value="">Semua Perangkat</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label for="filterLevel" class="form-label fw-semibold">Level</label>
                <select id="filterLevel" class="form-select">
                    <option value="">Semua Level</option>
                    <option value="sedang">Sedang</option>
                    <option value="buruk">Buruk</option>
                    <option value="berbahaya">Berbahaya</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label for="filterReadStatus" class="form-label fw-semibold">Status Baca</label>
                <select id="filterReadStatus" class="form-select">
                    <option value="all">Semua</option>
                    <option value="unread">Belum Dibaca</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label for="filterStartDate" class="form-label fw-semibold">Tanggal Mulai</label>
                <input id="filterStartDate" type="date" class="form-control">
            </div>
            <div class="col-lg-2 col-md-6">
                <label for="filterEndDate" class="form-label fw-semibold">Tanggal Akhir</label>
                <input id="filterEndDate" type="date" class="form-control">
            </div>
            <div class="col-lg-1 col-md-6">
                <div class="d-grid gap-2">
                    <button id="btnApplyFilter" class="btn btn-primary btn-sm">
                        <i class="bi bi-funnel me-1"></i>Terapkan
                    </button>
                    <button id="btnResetFilter" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
            <div class="col-12 d-flex justify-content-end">
                <button id="btnMarkAllRead" class="btn btn-warning btn-sm">
                    <i class="bi bi-check2-all me-1"></i>Tandai semua dibaca
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card card-soft">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-semibold mb-0">Daftar Alert</h6>
            <small id="alertCountInfo" class="text-muted">0 alert</small>
        </div>
        <div id="alertsTableContainer" class="empty-state">
            <i class="bi bi-inbox"></i>
            <div>Belum ada data alert.</div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let displayedAlerts = [];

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

    function getLevelClass(level) {
        const value = String(level || '').toLowerCase();
        if (value === 'sedang') return 'level-sedang';
        if (value === 'buruk') return 'level-buruk';
        if (value === 'berbahaya') return 'level-berbahaya';
        return 'level-sedang';
    }

    function buildAlertQuery() {
        const deviceId = document.getElementById('filterDeviceId')?.value || '';
        const level = document.getElementById('filterLevel')?.value || '';
        const readStatus = document.getElementById('filterReadStatus')?.value || 'all';
        const startDate = document.getElementById('filterStartDate')?.value || '';
        const endDate = document.getElementById('filterEndDate')?.value || '';

        const query = new URLSearchParams();

        if (deviceId) query.set('device_id', deviceId);
        if (level) query.set('level', level);
        if (readStatus === 'unread') query.set('unread', '1');
        if (startDate && endDate) {
            query.set('start_date', startDate);
            query.set('end_date', endDate);
        }

        return query.toString();
    }

    async function fetchDevices() {
        const select = document.getElementById('filterDeviceId');
        if (!select) {
            console.warn('Alerts page: elemen filterDeviceId tidak ditemukan');
            return;
        }

        try {
            const res = await fetch('/api/devices/status');
            if (!res.ok) {
                console.error('Alerts page: API devices/status gagal, HTTP ' + res.status);
                return;
            }

            const json = await res.json();
            const devices = (json && json.status && Array.isArray(json.data)) ? json.data : [];

            select.innerHTML = '<option value="">Semua Perangkat</option>';

            devices.forEach((device) => {
                const opt = document.createElement('option');
                opt.value = String(device.id ?? '');
                const code = device.device_code || '-';
                const room = device.room_name || '-';
                opt.textContent = `${code} - ${room}`;
                select.appendChild(opt);
            });
        } catch (error) {
            console.error('Alerts page: error fetch devices/status - ' + error.message, error);
        }
    }

    async function fetchAlerts() {
        const query = buildAlertQuery();
        const url = query ? `/api/alerts?${query}` : '/api/alerts';

        try {
            const res = await fetch(url);
            if (!res.ok) {
                console.error('Alerts page: API alerts gagal, HTTP ' + res.status);
                displayedAlerts = [];
                renderAlertsTable();
                return;
            }

            const json = await res.json();
            if (!json || !json.status || !Array.isArray(json.data)) {
                console.error('Alerts page: format respons alerts tidak valid', json);
                displayedAlerts = [];
                renderAlertsTable();
                return;
            }

            displayedAlerts = json.data;
            renderAlertsTable();
        } catch (error) {
            console.error('Alerts page: error fetch alerts - ' + error.message, error);
            displayedAlerts = [];
            renderAlertsTable();
        }
    }

    function renderAlertsTable() {
        const container = document.getElementById('alertsTableContainer');
        const counter = document.getElementById('alertCountInfo');

        if (!container || !counter) {
            console.warn('Alerts page: elemen tabel alert tidak ditemukan');
            return;
        }

        counter.textContent = `${displayedAlerts.length} alert`;

        if (!Array.isArray(displayedAlerts) || displayedAlerts.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-check-circle"></i>
                    <div>Tidak ada alert untuk filter saat ini.</div>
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
                            <th>Parameter</th>
                            <th>Nilai</th>
                            <th>Ambang</th>
                            <th>Level</th>
                            <th>Pesan</th>
                            <th>Rekomendasi</th>
                            <th>Status baca</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        displayedAlerts.forEach((row) => {
            const time = row.created_at ? new Date(row.created_at).toLocaleString('id-ID') : '-';
            const levelClass = getLevelClass(row.level);
            const levelText = row.level || '-';
            const isRead = Number(row.is_read) === 1;

            const readBadge = isRead ?
                '<span class="status-badge read-done">Sudah dibaca</span>' :
                '<span class="status-badge read-unread">Belum dibaca</span>';

            const actionButton = isRead ?
                '<span class="text-muted small">-</span>' :
                `<button type="button" class="btn btn-sm btn-outline-primary" onclick="markAlertRead(${Number(row.id)})"><i class="bi bi-check2 me-1"></i>Tandai dibaca</button>`;

            html += `
                <tr>
                    <td>${time}</td>
                    <td>${row.device_code || '-'}</td>
                    <td>${row.room_name || '-'}</td>
                    <td>${(row.parameter || '-').toUpperCase()}</td>
                    <td>${formatValue(row.value)}</td>
                    <td>${formatValue(row.threshold_value)}</td>
                    <td><span class="status-badge ${levelClass}">${levelText}</span></td>
                    <td class="text-wrap-soft">${row.message || '-'}</td>
                    <td class="text-wrap-soft">${row.recommendation || '-'}</td>
                    <td>${readBadge}</td>
                    <td>${actionButton}</td>
                </tr>
            `;
        });

        html += '</tbody></table></div>';
        container.innerHTML = html;
    }

    async function markAlertRead(id) {
        try {
            const res = await fetch(`/api/alerts/mark-read/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (!res.ok) {
                console.error('Alerts page: mark-read gagal, HTTP ' + res.status);
                return;
            }

            const json = await res.json();
            if (!json || !json.status) {
                console.error('Alerts page: respons mark-read tidak valid', json);
                return;
            }

            await fetchAlerts();
        } catch (error) {
            console.error('Alerts page: error mark-read - ' + error.message, error);
        }
    }

    async function markAllRead() {
        try {
            const res = await fetch('/api/alerts/mark-all-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (!res.ok) {
                console.error('Alerts page: mark-all-read gagal, HTTP ' + res.status);
                return;
            }

            const json = await res.json();
            if (!json || !json.status) {
                console.error('Alerts page: respons mark-all-read tidak valid', json);
                return;
            }

            await fetchAlerts();
        } catch (error) {
            console.error('Alerts page: error mark-all-read - ' + error.message, error);
        }
    }

    function bindEvents() {
        const btnApply = document.getElementById('btnApplyFilter');
        const btnReset = document.getElementById('btnResetFilter');
        const btnMarkAll = document.getElementById('btnMarkAllRead');

        if (!btnApply || !btnReset || !btnMarkAll) {
            console.warn('Alerts page: tombol aksi tidak lengkap');
            return;
        }

        btnApply.addEventListener('click', () => {
            fetchAlerts();
        });

        btnReset.addEventListener('click', () => {
            const device = document.getElementById('filterDeviceId');
            const level = document.getElementById('filterLevel');
            const readStatus = document.getElementById('filterReadStatus');
            const startDate = document.getElementById('filterStartDate');
            const endDate = document.getElementById('filterEndDate');

            if (device) device.value = '';
            if (level) level.value = '';
            if (readStatus) readStatus.value = 'all';
            if (startDate) startDate.value = '';
            if (endDate) endDate.value = '';

            fetchAlerts();
        });

        btnMarkAll.addEventListener('click', () => {
            markAllRead();
        });
    }

    document.addEventListener('DOMContentLoaded', async () => {
        bindEvents();
        await fetchDevices();
        await fetchAlerts();
    });
</script>
<?= $this->endSection() ?>