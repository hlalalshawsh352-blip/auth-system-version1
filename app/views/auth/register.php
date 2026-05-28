<!-- app/views/auth/register.php -->
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">

    <!-- Responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Secure Access</title>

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
        | Register Card
        |--------------------------------------------------------------------------
        */
        .register-card {
            width: 100%;
            max-width: 460px;

            border: none;
            border-radius: var(--border-radius);

            background: var(--card-bg);

            box-shadow: var(--shadow-main);

            animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;

            overflow: hidden;
        }

        /*
        |--------------------------------------------------------------------------
        | Card Body
        |--------------------------------------------------------------------------
        */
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
        .register-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        /*
        |--------------------------------------------------------------------------
        | Logo Container
        |--------------------------------------------------------------------------
        */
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

        /*
        |--------------------------------------------------------------------------
        | Logo Hover Effect
        |--------------------------------------------------------------------------
        */
        .register-card:hover .logo-container {
            transform: rotate(0deg) scale(1.05);
        }

        /*
        |--------------------------------------------------------------------------
        | Typography
        |--------------------------------------------------------------------------
        */
        .register-title {
            color: var(--text-color);

            font-size: 2rem;
            font-weight: 800;

            letter-spacing: -0.5px;
        }

        .register-subtitle {
            color: var(--muted-color);

            font-size: 0.95rem;
            margin-top: 8px;
        }

        /*
        |--------------------------------------------------------------------------
        | Labels
        |--------------------------------------------------------------------------
        */
        .form-label {
            font-size: 0.92rem;
            font-weight: 700;

            color: #475569;

            margin-bottom: 8px;
            padding-left: 4px;
        }

        /*
        |--------------------------------------------------------------------------
        | Custom Inputs
        |--------------------------------------------------------------------------
        */
        .custom-input {
            height: 55px;

            border: 2px solid transparent;
            border-radius: 14px;

            background: var(--input-bg);

            padding: 0 20px;

            font-size: 1rem;
            color: var(--text-color);

            transition:
                background-color var(--transition-speed) ease,
                border-color var(--transition-speed) ease,
                box-shadow var(--transition-speed) ease,
                transform var(--transition-speed) ease;
        }

        .custom-input::placeholder {
            color: #94a3b8;
        }

        .custom-input:focus {
            background: #ffffff;

            border-color: var(--primary-color);

            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.1);

            transform: translateY(-2px);
        }

        /*
        |--------------------------------------------------------------------------
        | Password Wrapper
        |--------------------------------------------------------------------------
        */
        .password-wrapper {
            position: relative;
        }

        .password-input {
            padding-right: 80px;
        }

        /*
        |--------------------------------------------------------------------------
        | Toggle Password Button
        |--------------------------------------------------------------------------
        */
        .toggle-password {
            position: absolute;

            top: 50%;
            right: 15px;

            transform: translateY(-50%);

            border: none;
            background: transparent;

            color: var(--primary-color);

            font-size: 0.85rem;
            font-weight: 700;

            letter-spacing: 0.5px;

            cursor: pointer;

            padding: 4px 6px;

            transition:
                opacity var(--transition-speed) ease,
                color var(--transition-speed) ease;
        }

        .toggle-password:hover {
            opacity: 0.7;
        }

        .toggle-password:focus {
            outline: none;
            color: var(--primary-hover);
        }

        /*
        |--------------------------------------------------------------------------
        | Register Button
        |--------------------------------------------------------------------------
        */
        .btn-register {
            height: 55px;

            border: none;
            border-radius: 14px;

            background: var(--primary-color);
            color: #ffffff;

            font-size: 1.05rem;
            font-weight: 700;

            transition:
                transform var(--transition-speed) ease,
                background-color var(--transition-speed) ease,
                box-shadow var(--transition-speed) ease;
        }

        .btn-register:hover {
            background: var(--primary-hover);

            transform: translateY(-3px);

            box-shadow: 0 15px 25px rgba(79, 70, 229, 0.3);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        /*
        |--------------------------------------------------------------------------
        | Extra Links
        |--------------------------------------------------------------------------
        */
        .login-link {
            text-align: center;
            padding-top: 10px;
        }

        .login-link span {
            font-size: 0.95rem;
        }

        .login-link a {
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 600;
            transition: color var(--transition-speed) ease;
        }

        .login-link a:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        /*
        |--------------------------------------------------------------------------
        | Error Alert
        |--------------------------------------------------------------------------
        */
        .alert {
            border: none;
            border-radius: 14px;
        }

        /*
        |--------------------------------------------------------------------------
        | Reduced Motion Accessibility
        |--------------------------------------------------------------------------
        */
        @media (prefers-reduced-motion: reduce) {

            body,
            .register-card,
            .logo-container,
            .custom-input,
            .btn-register {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <!-- Main Container -->
    <div class="container">

        <!-- Register Card -->
        <div class="card register-card mx-auto">

            <!-- Card Body -->
            <div class="card-body">

                <!-- Header -->
                <div class="register-header">

                    <!-- Inline SVG Logo -->
                    <div class="logo-container">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="38"
                            height="38"
                            fill="currentColor"
                            viewBox="0 0 16 16">

                            <path d="M8 0a5 5 0 0 0-5 5v2H2a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-1V5a5 5 0 0 0-5-5zm3 7H5V5a3 3 0 1 1 6 0v2z" />
                        </svg>
                    </div>

                    <!-- Title -->
                    <h1 class="register-title mb-1">
                        Create Account
                    </h1>

                    <!-- Subtitle -->
                    <p class="register-subtitle mb-0">
                        Fill in your details to create a new account
                    </p>

                </div>

                <!-- Error Message -->
                <?php if (isset($error) && !empty($error)) : ?>

                    <div class="alert alert-danger text-center mb-4"
                        role="alert"
                        aria-live="polite">
                        <strong>Oops!</strong>
                        <?= htmlspecialchars($error) ?>

                    </div>

                <?php endif; ?>

                <!-- Register Form -->
                <form action="<?= BASE_URL ?>/register" method="POST"
                    class="needs-validation"
                    novalidate>

                    <!-- CSRF Token -->
                    <input type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

                    <!-- Full Name -->
                    <div class="mb-4">

                        <label for="name" class="form-label">
                            Full Name
                        </label>

                        <input id="name"
                            type="text"
                            name="name"
                            class="form-control custom-input"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                            aria-describedby="nameFeedback"
                            required>

                        <!-- Validation Message -->
                        <div id="nameFeedback"
                            class="invalid-feedback ps-2 mt-2">

                            Please enter your full name.

                        </div>

                    </div>

                    <!-- Email Address -->
                    <div class="mb-4">

                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input id="email"
                            type="email"
                            name="email"
                            class="form-control custom-input"
                            placeholder="name@example.com"
                            autocomplete="email"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                            aria-describedby="emailFeedback"
                            required>

                        <!-- Validation Message -->
                        <div id="emailFeedback"
                            class="invalid-feedback ps-2 mt-2">

                            Please provide a valid email address.

                        </div>

                    </div>

                    <!-- Password -->
                    <div class="mb-4">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <div class="password-wrapper">

                            <input id="password"
                                type="password"
                                name="password"
                                class="form-control custom-input password-input"
                                placeholder="Create a strong password"
                                autocomplete="new-password"
                                aria-describedby="passwordFeedback"
                                required>

                            <!-- Toggle Password -->
                            <button type="button"
                                class="toggle-password"
                                id="togglePasswordBtn"
                                aria-label="Show password"
                                aria-pressed="false">

                                SHOW

                            </button>

                        </div>

                        <!-- Validation Message -->
                        <div id="passwordFeedback"
                            class="invalid-feedback ps-2 mt-2">

                            Password is required.

                        </div>

                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid mb-4">

                        <button type="submit"
                            class="btn btn-register">

                            Register

                        </button>

                    </div>

                </form>

                <!-- Login Link -->
                <div class="login-link">

                    <span class="text-muted fw-semibold">
                        Already have an account?
                    </span>

                    <a href="<?= BASE_URL ?>/login" class="ms-1">
                        Sign In
                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="../../../public/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script>
        /*
        |--------------------------------------------------------------------------
        | Toggle Password Visibility
        |--------------------------------------------------------------------------
        */
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('password');

        toggleBtn.addEventListener('click', () => {

            // Current state
            const isHidden = passwordInput.type === 'password';

            // Toggle visibility
            passwordInput.type = isHidden ? 'text' : 'password';

            // Update button label
            toggleBtn.textContent = isHidden ? 'HIDE' : 'SHOW';

            // Accessibility states
            toggleBtn.setAttribute('aria-pressed', String(isHidden));
            toggleBtn.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Bootstrap Validation
        |--------------------------------------------------------------------------
        */
        (() => {
            'use strict';

            const forms = document.querySelectorAll('.needs-validation');

            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }

                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>

</body>

</html>