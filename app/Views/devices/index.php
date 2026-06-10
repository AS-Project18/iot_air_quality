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

    .summary-value {
        font-size: 1.6rem;
        font-weight: 700;
        line-height: 1.1;
    }

    .summary-label {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 0.45rem;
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

    .badge-online {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-offline {
        background: #fee2e2;
        color: #b91c1c;
    }

    .badge-db-online {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .badge-db-offline {
        background: #e2e8f0;
        color: #334155;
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
        font-size: 0.83rem;
        vertical-align: top;
        white-space: nowrap;
    }

    .text-wrap-soft {
        white-space: normal;
        min-width: 260px;
    }
</style>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-1">Status Perangkat</h5>
        <p class="page-subtitle">Monitoring koneksi dan status perangkat IoT.</p>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card card-soft h-100">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="summary-label">Total perangkat</div>
                        <div id="summaryTotal" class="summary-value">0</div>
                    </div>
                    <i class="bi bi-cpu fs-3 text-primary opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card card-soft h-100">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="summary-label">Perangkat online</div>
                        <div id="summaryOnline" class="summary-value text-success">0</div>
                    </div>
                    <i class="bi bi-wifi fs-3 text-success opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card card-soft h-100">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="summary-label">Perangkat offline</div>
                        <div id="summaryOffline" class="summary-value text-danger">0</div>
                    </div>
                    <i class="bi bi-wifi-off fs-3 text-danger opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card card-soft h-100">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="summary-label">Last update dashboard</div>
                        <div id="summaryLastUpdate" class="fw-semibold">-</div>
                    </div>
                    <i class="bi bi-clock-history fs-3 text-secondary opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-soft">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-semibold mb-0">Daftar Status Perangkat</h6>
            <small id="deviceCountInfo" class="text-muted">0 perangkat</small>
        </div>
        <div id="devicesTableContainer" class="empty-state">
            <i class="bi bi-inbox"></i>
            <div>Belum ada data perangkat.</div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let devices = [];
    let refreshTimer = null;

    function setText(id, value) {
        const el = document.getElementById(id);
        if (!el) {
            console.warn(`Devices page: elemen ${id} tidak ditemukan`);
            return;
        }
        el.textContent = value;
    }

    function getBadgeConnection(status) {
        const value = String(status || '').toLowerCase();
        if (value === 'online') {
            return '<span class="status-badge badge-online">Online</span>';
        }
        return '<span class="status-badge badge-offline">Offline</span>';
    }

    function getBadgeDatabase(status) {
        const value = String(status || '').toLowerCase();
        if (value === 'online') {
            return '<span class="status-badge badge-db-online">Online</span>';
        }
        return '<span class="status-badge badge-db-offline">Offline</span>';
    }

    function formatLastSeen(value) {
        if (!value) {
            return '-';
        }

        const date = new Date(value);
        if (Number.isNaN(date.getTime())) {
            return '-';
        }

        return date.toLocaleString('id-ID');
    }

    function getDescription(connectionStatus) {
        const value = String(connectionStatus || '').toLowerCase();
        if (value === 'online') {
            return 'Perangkat aktif dan mengirim data.';
        }
        return 'Perangkat tidak mengirim data lebih dari 2 menit.';
    }

    function updateSummary() {
        const total = devices.length;
        const online = devices.filter((item) => String(item.connection_status || '').toLowerCase() === 'online').length;
        const offline = total - online;

        setText('summaryTotal', String(total));
        setText('summaryOnline', String(online));
        setText('summaryOffline', String(offline));
        setText('summaryLastUpdate', new Date().toLocaleTimeString('id-ID'));
        setText('deviceCountInfo', `${total} perangkat`);
    }

    function renderTable() {
        const container = document.getElementById('devicesTableContainer');
        if (!container) {
            console.warn('Devices page: elemen devicesTableContainer tidak ditemukan');
            return;
        }

        if (!Array.isArray(devices) || devices.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-cpu"></i>
                    <div>Tidak ada data status perangkat saat ini.</div>
                </div>
            `;
            return;
        }

        let html = `
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Device Code</th>
                            <th>Nama Perangkat</th>
                            <th>Ruangan</th>
                            <th>Status Database</th>
                            <th>Connection Status</th>
                            <th>Last Seen</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        devices.forEach((item) => {
            const code = item.device_code || '-';
            const name = item.device_name || '-';
            const room = item.room_name || '-';
            const dbStatus = item.status || 'offline';
            const connStatus = item.connection_status || 'offline';
            const lastSeen = formatLastSeen(item.last_seen);
            const description = getDescription(connStatus);

            html += `
                <tr>
                    <td>${code}</td>
                    <td>${name}</td>
                    <td>${room}</td>
                    <td>${getBadgeDatabase(dbStatus)}</td>
                    <td>${getBadgeConnection(connStatus)}</td>
                    <td>${lastSeen}</td>
                    <td class="text-wrap-soft">${description}</td>
                </tr>
            `;
        });

        html += '</tbody></table></div>';
        container.innerHTML = html;
    }

    async function fetchDevicesStatus() {
        try {
            const res = await fetch('/api/devices/status');
            if (!res.ok) {
                console.error('Devices page: API devices/status gagal, HTTP ' + res.status);
                devices = [];
                updateSummary();
                renderTable();
                return;
            }

            const json = await res.json();
            if (!json || !json.status || !Array.isArray(json.data)) {
                console.error('Devices page: format respons devices/status tidak valid', json);
                devices = [];
                updateSummary();
                renderTable();
                return;
            }

            devices = json.data;
            updateSummary();
            renderTable();
        } catch (error) {
            console.error('Devices page: error fetch devices/status - ' + error.message, error);
            devices = [];
            updateSummary();
            renderTable();
        }
    }

    function startAutoRefresh() {
        fetchDevicesStatus();

        if (refreshTimer) {
            clearInterval(refreshTimer);
        }

        refreshTimer = setInterval(() => {
            fetchDevicesStatus();
        }, 5000);
    }

    document.addEventListener('DOMContentLoaded', () => {
        startAutoRefresh();
    });
</script>
<?= $this->endSection() ?>