<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$fmt = static function ($value, int $decimals = 2): string {
    if ($value === null || $value === '') {
        return '-';
    }

    if (! is_numeric($value)) {
        return '-';
    }

    return number_format((float) $value, $decimals, '.', '');
};

$statusClass = static function ($status): string {
    $status = strtolower((string) $status);

    return match ($status) {
        'sedang' => 'status-sedang',
        'buruk' => 'status-buruk',
        'berbahaya' => 'status-berbahaya',
        default => 'status-baik',
    };
};
?>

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

    .summary-label {
        font-size: 0.78rem;
        color: #64748b;
        margin-bottom: 0.35rem;
    }

    .summary-value {
        font-size: 1.3rem;
        font-weight: 700;
        line-height: 1.15;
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

    .status-baik {
        background: #dcfce7;
        color: #15803d;
    }

    .status-sedang {
        background: #fef3c7;
        color: #b45309;
    }

    .status-buruk {
        background: #fed7aa;
        color: #c2410c;
    }

    .status-berbahaya {
        background: #fee2e2;
        color: #b91c1c;
    }

    .chart-wrap {
        position: relative;
        height: 300px;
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

    .text-wrap-soft {
        white-space: normal;
        min-width: 220px;
    }

    @media print {

        #sidebar,
        #topnav,
        .sidebar-backdrop,
        .no-print,
        footer,
        #topnav+* {
            display: none !important;
        }

        #main-wrapper {
            margin-left: 0 !important;
        }

        #page-content {
            padding: 0 !important;
            background: #fff !important;
        }

        .card-soft {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
    }
</style>

<div id="reportArea">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-1">Laporan Monitoring</h5>
            <p class="page-subtitle">Rekap kualitas udara berdasarkan data sensor dan alert.</p>
        </div>
    </div>

    <div class="card card-soft mb-3 no-print">
        <div class="card-body p-3 p-md-4">
            <form method="get" action="<?= site_url('/reports') ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4 col-md-6">
                        <label for="device_id" class="form-label fw-semibold">Perangkat</label>
                        <select id="device_id" name="device_id" class="form-select">
                            <option value="">Semua Perangkat</option>
                            <?php foreach ($devices as $device): ?>
                                <option value="<?= esc($device['id']) ?>" <?= ((string) ($filters['device_id'] ?? '') === (string) $device['id']) ? 'selected' : '' ?>>
                                    <?= esc(($device['device_code'] ?? '-') . ' - ' . ($device['room_name'] ?? '-')) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label for="start_date" class="form-label fw-semibold">Tanggal Mulai</label>
                        <input id="start_date" type="date" name="start_date" class="form-control" value="<?= esc($filters['start_date'] ?? '') ?>">
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label for="end_date" class="form-label fw-semibold">Tanggal Akhir</label>
                        <input id="end_date" type="date" name="end_date" class="form-control" value="<?= esc($filters['end_date'] ?? '') ?>">
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-funnel me-1"></i>Terapkan Filter
                            </button>
                            <a href="<?= site_url('/reports') ?>" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                            </a>
                        </div>
                    </div>
                    <div class="col-12 d-flex justify-content-end gap-2">
                        <button id="btnPrint" type="button" class="btn btn-outline-dark btn-sm">
                            <i class="bi bi-printer me-1"></i>Cetak / Print
                        </button>
                        <button id="btnExportCsv" type="button" class="btn btn-success btn-sm">
                            <i class="bi bi-download me-1"></i>Export CSV
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="summary-label">Total data sensor</div>
                    <div class="summary-value"><?= esc((string) ($summary['total_sensor_data'] ?? 0)) ?></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="summary-label">Rata-rata PM2.5</div>
                    <div class="summary-value"><?= esc($fmt($summary['avg_pm25'] ?? null)) ?></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="summary-label">PM2.5 tertinggi</div>
                    <div class="summary-value"><?= esc($fmt($summary['max_pm25'] ?? null)) ?></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="summary-label">CO tertinggi</div>
                    <div class="summary-value"><?= esc($fmt($summary['max_co'] ?? null)) ?></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="summary-label">Rata-rata eCO2</div>
                    <div class="summary-value"><?= esc($fmt($summary['avg_eco2'] ?? null)) ?></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="summary-label">Rata-rata TVOC</div>
                    <div class="summary-value"><?= esc($fmt($summary['avg_tvoc'] ?? null)) ?></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="summary-label">Rata-rata suhu</div>
                    <div class="summary-value"><?= esc($fmt($summary['avg_temperature'] ?? null)) ?></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="summary-label">Rata-rata kelembaban</div>
                    <div class="summary-value"><?= esc($fmt($summary['avg_humidity'] ?? null)) ?></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="summary-label">Jumlah alert</div>
                    <div class="summary-value"><?= esc((string) ($summary['alert_count'] ?? 0)) ?></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="summary-label">Status udara dominan</div>
                    <div class="summary-value"><span class="status-badge <?= esc($statusClass($summary['dominant_status'] ?? 'baik')) ?>"><?= esc($summary['dominant_status'] ?? '-') ?></span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-xl-5">
            <div class="card card-soft h-100">
                <div class="card-body p-3 p-md-4">
                    <h6 class="fw-semibold mb-3">Rekap Status Kualitas Udara</h6>
                    <div class="table-responsive mb-3">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Status</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="status-badge status-baik">baik</span></td>
                                    <td><?= esc((string) ($statusCounts['baik'] ?? 0)) ?></td>
                                </tr>
                                <tr>
                                    <td><span class="status-badge status-sedang">sedang</span></td>
                                    <td><?= esc((string) ($statusCounts['sedang'] ?? 0)) ?></td>
                                </tr>
                                <tr>
                                    <td><span class="status-badge status-buruk">buruk</span></td>
                                    <td><?= esc((string) ($statusCounts['buruk'] ?? 0)) ?></td>
                                </tr>
                                <tr>
                                    <td><span class="status-badge status-berbahaya">berbahaya</span></td>
                                    <td><?= esc((string) ($statusCounts['berbahaya'] ?? 0)) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="statusDistributionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="card card-soft h-100">
                <div class="card-body p-3 p-md-4">
                    <h6 class="fw-semibold mb-3">Rata-rata Parameter Utama</h6>
                    <div class="chart-wrap">
                        <canvas id="mainParametersChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-soft">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-semibold mb-0">Alert Ringkas</h6>
                <small class="text-muted"><?= esc((string) count($alerts)) ?> data</small>
            </div>

            <?php if (empty($alerts)): ?>
                <div class="empty-state">
                    <i class="bi bi-check-circle"></i>
                    <div>Tidak ada data alert pada rentang filter saat ini.</div>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="alertSummaryTable">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <th>Device</th>
                                <th>Ruangan</th>
                                <th>Parameter</th>
                                <th>Nilai</th>
                                <th>Level</th>
                                <th>Rekomendasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alerts as $alert): ?>
                                <?php
                                $level = strtolower((string) ($alert['level'] ?? 'sedang'));
                                $levelClass = $statusClass($level);
                                ?>
                                <tr>
                                    <td><?= esc($alert['created_at'] ?? '-') ?></td>
                                    <td><?= esc($alert['device_code'] ?? ($alert['device_name'] ?? '-')) ?></td>
                                    <td><?= esc($alert['room_name'] ?? '-') ?></td>
                                    <td><?= esc(strtoupper((string) ($alert['parameter'] ?? '-'))) ?></td>
                                    <td><?= esc($fmt($alert['value'] ?? null)) ?></td>
                                    <td><span class="status-badge <?= esc($levelClass) ?>"><?= esc($level) ?></span></td>
                                    <td class="text-wrap-soft"><?= esc($alert['recommendation'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const reportSummary = <?= json_encode($summary, JSON_UNESCAPED_UNICODE) ?>;
    const reportStatusCounts = <?= json_encode($statusCounts, JSON_UNESCAPED_UNICODE) ?>;
    const reportAlerts = <?= json_encode($alerts, JSON_UNESCAPED_UNICODE) ?>;

    let statusDistributionChart = null;
    let mainParametersChart = null;

    function toNumber(value) {
        if (value === null || value === undefined || value === '') {
            return 0;
        }
        const parsed = parseFloat(value);
        return Number.isNaN(parsed) ? 0 : parsed;
    }

    function safeText(value) {
        if (value === null || value === undefined) {
            return '-';
        }
        return String(value);
    }

    function escapeCsv(text) {
        const value = safeText(text);
        if (value.includes(',') || value.includes('"') || value.includes('\n')) {
            return '"' + value.replace(/"/g, '""') + '"';
        }
        return value;
    }

    function initStatusDistributionChart() {
        const canvas = document.getElementById('statusDistributionChart');
        if (!canvas) {
            console.error('Reports page: canvas statusDistributionChart tidak ditemukan');
            return;
        }

        if (statusDistributionChart) {
            statusDistributionChart.destroy();
        }

        const values = [
            toNumber(reportStatusCounts.baik),
            toNumber(reportStatusCounts.sedang),
            toNumber(reportStatusCounts.buruk),
            toNumber(reportStatusCounts.berbahaya)
        ];

        const total = values.reduce((acc, curr) => acc + curr, 0);

        statusDistributionChart = new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['baik', 'sedang', 'buruk', 'berbahaya'],
                datasets: [{
                    data: total > 0 ? values : [1, 1, 1, 1],
                    backgroundColor: ['#22c55e', '#f59e0b', '#f97316', '#ef4444'],
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (total <= 0) {
                                    return context.label + ': 0';
                                }
                                return context.label + ': ' + values[context.dataIndex];
                            }
                        }
                    }
                }
            }
        });
    }

    function initMainParametersChart() {
        const canvas = document.getElementById('mainParametersChart');
        if (!canvas) {
            console.error('Reports page: canvas mainParametersChart tidak ditemukan');
            return;
        }

        if (mainParametersChart) {
            mainParametersChart.destroy();
        }

        const values = [
            toNumber(reportSummary.avg_pm25),
            toNumber(reportSummary.max_co),
            toNumber(reportSummary.avg_eco2),
            toNumber(reportSummary.avg_tvoc)
        ];

        mainParametersChart = new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['PM2.5', 'CO', 'eCO2', 'TVOC'],
                datasets: [{
                    label: 'Nilai',
                    data: values,
                    backgroundColor: ['#3b82f6', '#f59e0b', '#8b5cf6', '#ec4899'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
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

    function exportCsv() {
        const summaryRows = [
            ['Total data sensor', reportSummary.total_sensor_data ?? 0],
            ['Rata-rata PM2.5', reportSummary.avg_pm25 ?? '-'],
            ['PM2.5 tertinggi', reportSummary.max_pm25 ?? '-'],
            ['CO tertinggi', reportSummary.max_co ?? '-'],
            ['Rata-rata eCO2', reportSummary.avg_eco2 ?? '-'],
            ['Rata-rata TVOC', reportSummary.avg_tvoc ?? '-'],
            ['Rata-rata suhu', reportSummary.avg_temperature ?? '-'],
            ['Rata-rata kelembaban', reportSummary.avg_humidity ?? '-'],
            ['Jumlah alert', reportSummary.alert_count ?? 0],
            ['Status udara dominan', reportSummary.dominant_status ?? '-']
        ];

        const lines = [];
        lines.push('Ringkasan Laporan,Nilai');
        summaryRows.forEach((row) => {
            lines.push(escapeCsv(row[0]) + ',' + escapeCsv(row[1]));
        });

        lines.push('');
        lines.push('Waktu,Device,Ruangan,Parameter,Nilai,Level,Rekomendasi');

        if (Array.isArray(reportAlerts) && reportAlerts.length > 0) {
            reportAlerts.forEach((item) => {
                const row = [
                    item?.created_at ?? '-',
                    item?.device_code ?? item?.device_name ?? '-',
                    item?.room_name ?? '-',
                    (item?.parameter ?? '-').toString().toUpperCase(),
                    item?.value ?? '-',
                    item?.level ?? '-',
                    item?.recommendation ?? '-'
                ];
                lines.push(row.map(escapeCsv).join(','));
            });
        }

        const csv = '\uFEFF' + lines.join('\n');
        const blob = new Blob([csv], {
            type: 'text/csv;charset=utf-8;'
        });

        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'laporan-monitoring-kualitas-udara.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(link.href);
    }

    function bindActions() {
        const printBtn = document.getElementById('btnPrint');
        const exportBtn = document.getElementById('btnExportCsv');

        if (printBtn) {
            printBtn.addEventListener('click', function() {
                window.print();
            });
        }

        if (exportBtn) {
            exportBtn.addEventListener('click', function() {
                try {
                    exportCsv();
                } catch (error) {
                    console.error('Reports page: gagal export CSV - ' + error.message, error);
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        try {
            initStatusDistributionChart();
            initMainParametersChart();
            bindActions();
        } catch (error) {
            console.error('Reports page: inisialisasi halaman gagal - ' + error.message, error);
        }
    });
</script>
<?= $this->endSection() ?>