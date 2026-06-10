<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Monitoring Kualitas Udara Indoor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 1rem;
        }

        .login-card {
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            padding: 2.5rem 2rem 2rem;
            text-align: center;
            color: #fff;
        }

        .login-header .icon-wrap {
            width: 64px;
            height: 64px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            backdrop-filter: blur(4px);
        }

        .login-header h1 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .login-header p {
            font-size: 0.8rem;
            opacity: 0.85;
            margin: 0;
        }

        .login-body {
            padding: 2rem 2rem 2.5rem;
            background: #fff;
        }

        .form-control {
            border-radius: 0.625rem;
            padding: 0.625rem 0.875rem;
            font-size: 0.9rem;
        }

        .form-control:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.2rem rgba(42, 82, 152, 0.2);
        }

        .input-group-text {
            border-radius: 0.625rem 0 0 0.625rem;
            background: #f0f4ff;
            border-color: #dee2e6;
            color: #2a5298;
        }

        .input-group .form-control {
            border-radius: 0 0.625rem 0.625rem 0;
        }

        .btn-login {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border: none;
            border-radius: 0.625rem;
            padding: 0.7rem;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.03em;
            transition: opacity 0.2s;
        }

        .btn-login:hover {
            opacity: 0.9;
        }

        .footer-note {
            text-align: center;
            font-size: 0.75rem;
            color: #adb5bd;
            margin-top: 1.5rem;
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="card login-card">
            <div class="login-header">
                <div class="icon-wrap">
                    <i class="bi bi-wind fs-3"></i>
                </div>
                <h1>Monitoring Kualitas Udara Indoor</h1>
                <p>Dashboard IoT untuk pemantauan kualitas udara ruangan</p>
            </div>

            <div class="login-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 py-2 mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                        <span><?= esc(session()->getFlashdata('error')) ?></span>
                    </div>
                <?php endif ?>

                <form action="<?= site_url('/login') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold small text-secondary">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="form-control"
                                placeholder="Masukkan username"
                                value="<?= esc(request()->getPost('username') ?? '') ?>"
                                required
                                autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold small text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-login w-100 text-white">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>
                </form>
            </div>
        </div>

        <p class="footer-note">
            <i class="bi bi-shield-lock me-1"></i>Sistem Monitoring Kualitas Udara Indoor &copy; <?= date('Y') ?>
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>