<?php
// app/views/dashboard.php
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">

    <!-- Responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Secure Access</title>

    <!-- Bootstrap CSS (Offline) -->
    <link rel="stylesheet" href="../../../public/assets/vendor/bootstrap/css/bootstrap.min.css">

    <style>
        /*
        |--------------------------------------------------------------------------
        | Root Variables
        |--------------------------------------------------------------------------
        */
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;

            /* Danger colors for logout */
            --danger-color: #ef4444;
            --danger-hover: #dc2626;

            --bg-color-1: #0f172a;
            --bg-color-2: #1e1b4b;
            --bg-color-3: #312e81;

            --card-bg: rgba(255, 255, 255, 0.98);
            --input-bg: #f8fafc;

            --text-color: #1e293b;
            --muted-color: #64748b;

            --border-radius: 20px;
            --shadow-main: 0 25px 50px -12px rgba(0, 0, 0, 0.5);

            --transition-speed: 0.35s;
        }

        /*
        |--------------------------------------------------------------------------
        | Global Reset
        |--------------------------------------------------------------------------
        */
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 20px;

            display: flex;
            justify-content: center;
            align-items: center;

            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

            background: linear-gradient(-45deg,
                    var(--bg-color-1),
                    var(--bg-color-2),
                    var(--bg-color-3),
                    var(--bg-color-1));

            background-size: 400% 400%;
            animation: gradientBG 12s ease infinite;
        }

        /*
        |--------------------------------------------------------------------------
        | Background Animation
        |--------------------------------------------------------------------------
        */
        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Card Entrance Animation
        |--------------------------------------------------------------------------
        */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Dashboard Card
        |--------------------------------------------------------------------------
        */
        .dashboard-card {
            width: 100%;
            max-width: 460px;

            border: none;
            border-radius: var(--border-radius);

            background: var(--card-bg);

            box-shadow: var(--shadow-main);

            animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;

            overflow: hidden;
        }

        .card-body {
            padding: 2rem;
        }

        @media (min-width: 768px) {
            .card-body {
                padding: 3rem;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Header
        |--------------------------------------------------------------------------
        */
        .dashboard-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo-container {
            width: 85px;
            height: 85px;

            margin: 0 auto 20px;

            border-radius: 24px;

            display: flex;
            justify-content: center;
            align-items: center;

            background: rgba(79, 70, 229, 0.1);
            color: var(--primary-color);

            transform: rotate(-5deg);

            transition:
                transform var(--transition-speed) ease,
                background-color var(--transition-speed) ease;
        }

        .dashboard-card:hover .logo-container {
            transform: rotate(0deg) scale(1.05);
        }

        .dashboard-title {
            color: var(--text-color);
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .dashboard-subtitle {
            color: var(--muted-color);
            font-size: 0.95rem;
            margin-top: 8px;
        }

        /*
        |--------------------------------------------------------------------------
        | Info Displays (Read-only styling)
        |--------------------------------------------------------------------------
        */
        .info-label {
            font-size: 0.92rem;
            font-weight: 700;
            color: #475569;
            margin-bottom: 8px;
            padding-left: 4px;
            display: block;
        }

        .info-box {
            height: 55px;
            border: 2px solid transparent;
            border-radius: 14px;
            background: var(--input-bg);
            padding: 0 20px;
            font-size: 1rem;
            color: var(--text-color);
            font-weight: 600;

            display: flex;
            align-items: center;

            transition:
                background-color var(--transition-speed) ease,
                box-shadow var(--transition-speed) ease,
                transform var(--transition-speed) ease;
        }

        .info-box:hover {
            background: #ffffff;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.05);
            transform: translateY(-2px);
        }

        /*
        |--------------------------------------------------------------------------
        | Logout Button
        |--------------------------------------------------------------------------
        */
        .btn-logout {
            height: 55px;
            border: none;
            border-radius: 14px;
            background: var(--danger-color);
            color: #ffffff;
            font-size: 1.05rem;
            font-weight: 700;
            text-decoration: none;

            display: flex;
            align-items: center;
            justify-content: center;

            transition:
                transform var(--transition-speed) ease,
                background-color var(--transition-speed) ease,
                box-shadow var(--transition-speed) ease;
        }

        .btn-logout:hover {
            background: var(--danger-hover);
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(239, 68, 68, 0.3);
        }

        .btn-logout:active {
            transform: translateY(0);
        }

        /*
        |--------------------------------------------------------------------------
        | Reduced Motion Accessibility
        |--------------------------------------------------------------------------
        */
        @media (prefers-reduced-motion: reduce) {

            body,
            .dashboard-card,
            .logo-container,
            .info-box,
            .btn-logout {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <!-- Main Container -->
    <div class="container">

        <!-- Dashboard Card -->
        <div class="card dashboard-card mx-auto">

            <!-- Card Body -->
            <div class="card-body">

                <!-- Header -->
                <div class="dashboard-header">

                    <!-- Inline SVG Logo (User Icon) -->
                    <div class="logo-container">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="38"
                            height="38"
                            fill="currentColor"
                            viewBox="0 0 16 16">
                            <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z" />
                        </svg>
                    </div>

                    <!-- Title -->
                    <h1 class="dashboard-title mb-1">
                        Dashboard
                    </h1>

                    <!-- Subtitle -->
                    <p class="dashboard-subtitle mb-0">
                        Welcome back to your account
                    </p>

                </div>

                <!-- User Details Section -->

                <!-- Full Name -->
                <div class="mb-4">
                    <span class="info-label">Full Name</span>
                    <div class="info-box">
                        <?= htmlspecialchars($user['name'] ?? 'User') ?>
                    </div>
                </div>

                <!-- Email Address -->
                <div class="mb-5">
                    <span class="info-label">Email Address</span>
                    <div class="info-box text-muted">
                        <?= htmlspecialchars($user['email'] ?? '') ?>
                    </div>
                </div>

                <!-- Logout Button -->
                <div class="d-grid mb-2">
                    <a href="<?= BASE_URL ?>/logout" class="btn-logout">
                        Logout
                    </a>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="../../../public/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>