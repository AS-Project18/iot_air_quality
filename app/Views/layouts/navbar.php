<style>
    #topnav {
        height: var(--navbar-height);
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        padding: 0 1.25rem;
        gap: 0.75rem;
        position: sticky;
        top: 0;
        z-index: 1030;
    }

    #topnav .page-title {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    #topnav .breadcrumb {
        margin: 0;
        font-size: 0.8rem;
    }

    #topnav .topnav-right {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    #topnav .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        transition: background 0.15s;
    }

    #topnav .btn-icon:hover {
        background: #f1f5f9;
    }

    .realtime-badge {
        font-size: 0.7rem;
        background: #dcfce7;
        color: #15803d;
        border-radius: 999px;
        padding: 2px 10px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .realtime-badge .dot {
        width: 6px;
        height: 6px;
        background: #22c55e;
        border-radius: 50%;
        animation: pulse-dot 1.5s infinite;
    }

    @keyframes pulse-dot {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.3;
        }
    }
</style>

<header id="topnav">
    <!-- Hamburger (mobile) -->
    <button class="btn-icon d-lg-none" onclick="toggleSidebar()" aria-label="Toggle sidebar">
        <i class="bi bi-list fs-5"></i>
    </button>

    <!-- Page title -->
    <div>
        <h6 class="page-title"><?= esc($pageTitle ?? 'Dashboard') ?></h6>
    </div>

    <div class="topnav-right">
        <!-- Live indicator -->
        <span class="realtime-badge">
            <span class="dot"></span>
            Live
        </span>

        <!-- Logout shortcut -->
        <a href="<?= site_url('/logout') ?>" class="btn-icon text-decoration-none" title="Logout">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>
</header>