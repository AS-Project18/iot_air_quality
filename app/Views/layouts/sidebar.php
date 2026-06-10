<style>
    .sidebar-brand {
        padding: 1.25rem 1.25rem 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
    }

    .sidebar-brand .brand-icon {
        width: 40px;
        height: 40px;
        background: #1d4ed8;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sidebar-brand .brand-text {
        line-height: 1.2;
    }

    .sidebar-brand .brand-text .title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #f1f5f9;
    }

    .sidebar-brand .brand-text .subtitle {
        font-size: 0.7rem;
        color: #94a3b8;
    }

    .sidebar-nav {
        flex: 1;
        overflow-y: auto;
        padding: 0.75rem 0.75rem 0;
    }

    .sidebar-nav::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-nav::-webkit-scrollbar-thumb {
        background: #334155;
        border-radius: 4px;
    }

    .nav-section-label {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #475569;
        padding: 0.75rem 0.5rem 0.35rem;
        margin-top: 0.25rem;
    }

    .sidebar-nav .nav-link {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        padding: 0.6rem 0.875rem;
        border-radius: 0.6rem;
        color: #94a3b8;
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.15s, color 0.15s;
        margin-bottom: 2px;
    }

    .sidebar-nav .nav-link i {
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .sidebar-nav .nav-link:hover {
        background: #1e293b;
        color: #e2e8f0;
    }

    .sidebar-nav .nav-link.active {
        background: #1d4ed8;
        color: #fff;
    }

    .sidebar-footer {
        padding: 1rem 0.75rem;
        border-top: 1px solid rgba(255, 255, 255, .08);
    }

    .sidebar-footer .user-info {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        padding: 0.5rem 0.875rem;
        border-radius: 0.6rem;
        background: #1e293b;
        margin-bottom: 0.5rem;
    }

    .sidebar-footer .avatar {
        width: 34px;
        height: 34px;
        background: #1d4ed8;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .sidebar-footer .user-name {
        font-size: 0.8rem;
        font-weight: 600;
        color: #e2e8f0;
    }

    .sidebar-footer .user-role {
        font-size: 0.7rem;
        color: #64748b;
    }
</style>

<nav id="sidebar">
    <!-- Brand -->
    <div class="sidebar-brand d-flex align-items-center gap-2">
        <div class="brand-icon">
            <i class="bi bi-wind text-white fs-5"></i>
        </div>
        <div class="brand-text">
            <div class="title">Kualitas Udara</div>
            <div class="subtitle">Indoor IoT Monitor</div>
        </div>
    </div>

    <!-- Nav -->
    <div class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>

        <a href="<?= site_url('/dashboard') ?>"
            class="nav-link <?= (uri_string() === 'dashboard') ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="<?= site_url('/readings/history') ?>"
            class="nav-link <?= str_starts_with(uri_string(), 'readings') ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i>
            <span>Histori Data</span>
        </a>

        <a href="<?= site_url('/predictions') ?>"
            class="nav-link <?= str_starts_with(uri_string(), 'predictions') ? 'active' : '' ?>">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Prediksi</span>
        </a>

        <a href="<?= site_url('/alerts') ?>"
            class="nav-link <?= str_starts_with(uri_string(), 'alerts') ? 'active' : '' ?>">
            <i class="bi bi-bell-fill"></i>
            <span>Alert</span>
        </a>

        <div class="nav-section-label">Perangkat</div>

        <a href="<?= site_url('/devices') ?>"
            class="nav-link <?= str_starts_with(uri_string(), 'devices') ? 'active' : '' ?>">
            <i class="bi bi-cpu-fill"></i>
            <span>Status Perangkat</span>
        </a>

        <div class="nav-section-label">Lainnya</div>

        <a href="<?= site_url('/reports') ?>"
            class="nav-link <?= str_starts_with(uri_string(), 'reports') ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-bar-graph-fill"></i>
            <span>Laporan</span>
        </a>
    </div>

    <!-- Footer: user info + logout -->
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div>
                <div class="user-name"><?= esc(session()->get('username') ?? '-') ?></div>
                <div class="user-role"><?= esc(ucfirst(session()->get('role') ?? '')) ?></div>
            </div>
        </div>

        <a href="<?= site_url('/logout') ?>" class="nav-link text-danger">
            <i class="bi bi-box-arrow-left"></i>
            <span>Logout</span>
        </a>
    </div>
</nav>