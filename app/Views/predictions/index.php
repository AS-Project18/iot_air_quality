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

    .prediction-value {
        font-size: 1.45rem;
        font-weight: 700;
        line-height: 1.1;
    }

    .metric-label {
        color: #64748b;
        font-size: 0.8rem;
        margin-bottom: 0.3rem;
    }

    .status-badge,
    .trend-badge {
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

    .trend-naik {
        background: #fee2e2;
        color: #c2410c;
    }

    .trend-turun {
        background: #dcfce7;
        color: #15803d;
    }

    .trend-stabil {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .chart-wrap {
        position: relative;
        height: 300px;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #64748b;
    }

    .empty-state i {
        display: block;
        font-size: 2.5rem;
        opacity: 0.25;
        margin-bottom: 0.7rem;
    }
</style>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-1">Prediksi Kualitas Udara</h5>
        <p class="page-subtitle">Perkiraan kondisi kualitas udara berdasarkan data historis sensor.</p>
    </div>
    <div class="d-flex gap-2">
        <button id="btnGeneratePrediction" class="btn btn-primary">
            <i class="bi bi-magic me-1"></i>Generate Prediksi
        </button>
        <button id="btnRefreshPrediction" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-clockwise me-1"></i>Refresh Data
        </button>
    </div>
</div>

<div id="predictionEmptyState" class="card card-soft">
    <div class="card-body empty-state">
        <i class="bi bi-graph-up"></i>
        <div class="fw-semibold mb-1">Belum ada data prediksi.</div>
        <div>Klik Generate Prediksi untuk membuat prediksi pertama.</div>
    </div>
</div>

<div id="predictionContent" class="d-none">
    <div class="card card-soft mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="row g-3 align-items-start">
                <div class="col-12 col-lg-4">
                    <div class="metric-label">Perangkat</div>
                    <div class="fw-semibold" id="deviceName">-</div>
                    <small class="text-muted" id="roomName">-</small>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="metric-label">Status Prediksi</div>
                    <div id="predictedStatusBadge" class="status-badge status-baik">-</div>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="metric-label">Arah Tren</div>
                    <div id="trendDirectionBadge" class="trend-badge trend-stabil">-</div>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="metric-label">Horizon Prediksi</div>
                    <div class="fw-semibold" id="predictionMinutes">-</div>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="metric-label">Confidence</div>
                    <div class="fw-semibold" id="confidencePercent">-</div>
                </div>
                <div class="col-12">
                    <div class="metric-label">Waktu Prediksi</div>
                    <div class="fw-semibold" id="predictionCreatedAt">-</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="metric-label">PM2.5</div>
                    <div id="predPm25" class="prediction-value">-</div>
                    <small class="text-muted">µg/m³</small>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="metric-label">CO</div>
                    <div id="predCo" class="prediction-value">-</div>
                    <small class="text-muted">ppm</small>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="metric-label">eCO2</div>
                    <div id="predEco2" class="prediction-value">-</div>
                    <small class="text-muted">ppm</small>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="metric-label">TVOC</div>
                    <div id="predTvoc" class="prediction-value">-</div>
                    <small class="text-muted">ppb</small>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="metric-label">Suhu</div>
                    <div id="predTemperature" class="prediction-value">-</div>
                    <small class="text-muted">°C</small>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-soft h-100">
                <div class="card-body p-3">
                    <div class="metric-label">Kelembaban</div>
                    <div id="predHumidity" class="prediction-value">-</div>
                    <small class="text-muted">%</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-7">
            <div class="card card-soft h-100">
                <div class="card-body p-3 p-md-4">
                    <h6 class="fw-semibold mb-3">Prediksi Polutan Utama (30 Menit)</h6>
                    <div class="chart-wrap">
                        <canvas id="predictionBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-5">
            <div class="card card-soft h-100">
                <div class="card-body p-3 p-md-4">
                    <h6 class="fw-semibold mb-3">Prediksi Suhu dan Kelembaban</h6>
                    <div class="chart-wrap">
                        <canvas id="predictionClimateChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let barChart = null;
    let climateChart = null;
    let latestPrediction = null;

    function setText(id, value) {
        const el = document.getElementById(id);
        if (!el) {
            console.warn(`Predictions page: elemen ${id} tidak ditemukan`);
            return;
        }
        el.textContent = value;
    }

    function setClass(id, className) {
        const el = document.getElementById(id);
        if (!el) {
            console.warn(`Predictions page: elemen ${id} tidak ditemukan`);
            return;
        }
        el.className = className;
    }

    function parseNum(value) {
        if (value === null || value === undefined || value === '') {
            return 0;
        }
        const num = parseFloat(value);
        return Number.isNaN(num) ? 0 : num;
    }

    function formatNumber(value) {
        const num = parseNum(value);
        return parseFloat(num.toFixed(2)).toString();
    }

    function formatConfidencePercent(value) {
        const num = parseNum(value);
        return `${Math.round(num * 100)}%`;
    }

    function getStatusClass(status) {
        const val = String(status || '').toLowerCase();
        if (val === 'sedang') return 'status-badge status-sedang';
        if (val === 'buruk') return 'status-badge status-buruk';
        if (val === 'berbahaya') return 'status-badge status-berbahaya';
        return 'status-badge status-baik';
    }

    function getTrendClass(trend) {
        const val = String(trend || '').toLowerCase();
        if (val === 'naik') return 'trend-badge trend-naik';
        if (val === 'turun') return 'trend-badge trend-turun';
        return 'trend-badge trend-stabil';
    }

    function destroyCharts() {
        if (barChart) {
            barChart.destroy();
            barChart = null;
        }

        if (climateChart) {
            climateChart.destroy();
            climateChart = null;
        }
    }

    function renderCharts(data) {
        const barCanvas = document.getElementById('predictionBarChart');
        const climateCanvas = document.getElementById('predictionClimateChart');

        if (!barCanvas || !climateCanvas) {
            console.warn('Predictions page: canvas chart tidak ditemukan');
            return;
        }

        destroyCharts();

        const pm25 = parseNum(data.predicted_pm25);
        const co = parseNum(data.predicted_co);
        const eco2 = parseNum(data.predicted_eco2);
        const tvoc = parseNum(data.predicted_tvoc);
        const temperature = parseNum(data.predicted_temperature);
        const humidity = parseNum(data.predicted_humidity);

        barChart = new Chart(barCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['PM2.5', 'CO', 'eCO2', 'TVOC'],
                datasets: [{
                    label: 'Nilai Prediksi',
                    data: [pm25, co, eco2, tvoc],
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

        climateChart = new Chart(climateCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: ['Prediksi 30 Menit'],
                datasets: [{
                        label: 'Suhu (°C)',
                        data: [temperature],
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22,163,74,0.15)',
                        fill: true,
                        tension: 0.35
                    },
                    {
                        label: 'Kelembaban (%)',
                        data: [humidity],
                        borderColor: '#0ea5e9',
                        backgroundColor: 'rgba(14,165,233,0.15)',
                        fill: true,
                        tension: 0.35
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

    function renderPrediction(data) {
        const emptyState = document.getElementById('predictionEmptyState');
        const content = document.getElementById('predictionContent');

        if (!emptyState || !content) {
            console.warn('Predictions page: kontainer utama prediksi tidak ditemukan');
            return;
        }

        if (!data) {
            emptyState.classList.remove('d-none');
            content.classList.add('d-none');
            destroyCharts();
            return;
        }

        emptyState.classList.add('d-none');
        content.classList.remove('d-none');

        setText('deviceName', data.device_name || '-');
        setText('roomName', data.room_name || '-');
        setText('predictedStatusBadge', data.predicted_status || '-');
        setClass('predictedStatusBadge', getStatusClass(data.predicted_status));

        setText('trendDirectionBadge', data.trend_direction || '-');
        setClass('trendDirectionBadge', getTrendClass(data.trend_direction));

        setText('predictionMinutes', `${data.prediction_minutes || 30} menit`);
        setText('confidencePercent', formatConfidencePercent(data.confidence_score));
        setText('predictionCreatedAt', data.created_at ? new Date(data.created_at).toLocaleString('id-ID') : '-');

        setText('predPm25', formatNumber(data.predicted_pm25));
        setText('predCo', formatNumber(data.predicted_co));
        setText('predEco2', formatNumber(data.predicted_eco2));
        setText('predTvoc', formatNumber(data.predicted_tvoc));
        setText('predTemperature', formatNumber(data.predicted_temperature));
        setText('predHumidity', formatNumber(data.predicted_humidity));

        renderCharts(data);
    }

    async function fetchLatestPrediction() {
        try {
            const res = await fetch('/api/predictions/latest');
            if (!res.ok) {
                console.error('Predictions page: API latest gagal, HTTP ' + res.status);
                renderPrediction(null);
                return;
            }

            const json = await res.json();
            if (!json || !json.status) {
                console.error('Predictions page: format respons latest tidak valid', json);
                renderPrediction(null);
                return;
            }

            latestPrediction = json.data || null;
            renderPrediction(latestPrediction);
        } catch (error) {
            console.error('Predictions page: error fetch latest - ' + error.message, error);
            renderPrediction(null);
        }
    }

    async function generatePrediction() {
        try {
            const res = await fetch('/api/predictions/generate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            });

            if (!res.ok) {
                let errBody = null;
                try {
                    errBody = await res.json();
                } catch (_e) {
                    errBody = null;
                }
                const msg = errBody?.message || ('Generate prediksi gagal. HTTP ' + res.status);
                console.error('Predictions page: generate gagal - ' + msg, errBody);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: msg
                });
                return;
            }

            const json = await res.json();
            if (!json || !json.status) {
                console.error('Predictions page: format respons generate tidak valid', json);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Respons generate prediksi tidak valid.'
                });
                return;
            }

            await fetchLatestPrediction();

            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: json.message || 'Prediksi berhasil dibuat.'
            });
        } catch (error) {
            console.error('Predictions page: error generate - ' + error.message, error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Terjadi kesalahan saat generate prediksi.'
            });
        }
    }

    function bindEvents() {
        const btnGenerate = document.getElementById('btnGeneratePrediction');
        const btnRefresh = document.getElementById('btnRefreshPrediction');

        if (!btnGenerate || !btnRefresh) {
            console.warn('Predictions page: tombol aksi tidak ditemukan');
            return;
        }

        btnGenerate.addEventListener('click', () => {
            generatePrediction();
        });

        btnRefresh.addEventListener('click', () => {
            fetchLatestPrediction();
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        bindEvents();
        fetchLatestPrediction();
    });
</script>

<?= $this->endSection() ?>