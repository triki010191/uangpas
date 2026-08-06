<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login | POS Uang Pas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Aplikasi POS Uang Pas" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <link href="{{ asset('css/plugins/global/plugins.bundle.css?v=7.0.6') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/css/style.bundle.css?v=7.0.6') }}" rel="stylesheet" type="text/css" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
        integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    <style>
        :root {
            --login-primary: #2563eb;
            --login-primary-dark: #1e40af;
            --login-soft: #eff6ff;
            --login-border: #bfdbfe;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: Poppins, Arial, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.18), transparent 34rem),
                linear-gradient(135deg, #eff6ff 0%, #f5f7fb 48%, #eef2f7 100%);
            color: #1f2937;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .login-shell {
            width: 100%;
            max-width: 1060px;
            overflow: hidden;
            border: 1px solid rgba(37, 99, 235, 0.12);
            border-radius: 2rem;
            background: #fff;
            box-shadow: 0 24px 70px rgba(31, 41, 55, 0.14);
        }

        .login-hero {
            position: relative;
            min-height: 620px;
            padding: 3rem;
            background:
                linear-gradient(145deg, rgba(37, 99, 235, 0.94), rgba(30, 64, 175, 0.9)),
                url("{{ asset('media/bg/home-2-bg.svg') }}") center/cover no-repeat;
            color: #fff;
        }

        .login-hero::after {
            content: "";
            position: absolute;
            right: -6rem;
            bottom: -6rem;
            width: 18rem;
            height: 18rem;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
        }

        .brand-logo {
            max-width: 180px;
            max-height: 76px;
            object-fit: contain;
            filter: drop-shadow(0 10px 24px rgba(0, 0, 0, 0.12));
        }

        .hero-title {
            margin-top: 2.5rem;
            font-size: clamp(2rem, 4vw, 3.1rem);
            line-height: 1.12;
            font-weight: 700;
            letter-spacing: -0.04em;
        }

        .hero-copy {
            max-width: 29rem;
            margin-top: 1rem;
            color: rgba(255, 255, 255, 0.88);
            font-size: 1rem;
            line-height: 1.8;
        }

        .hero-illustration {
            position: absolute;
            left: 2.5rem;
            right: 2.5rem;
            bottom: 2rem;
            z-index: 1;
            max-height: 250px;
            object-fit: contain;
        }

        .login-form-wrap {
            display: flex;
            min-height: 620px;
            align-items: center;
            justify-content: center;
            padding: 3rem 3.5rem;
            background: #fff;
        }

        .login-form-card {
            width: 100%;
            max-width: 420px;
        }

        .mobile-brand {
            display: none;
            margin-bottom: 1.75rem;
            text-align: center;
        }

        .mobile-brand img {
            max-width: 150px;
            max-height: 64px;
            object-fit: contain;
        }

        .form-title {
            margin-bottom: 0.5rem;
            font-size: 2rem;
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.03em;
        }

        .form-subtitle {
            margin-bottom: 2rem;
            color: #6b7280;
            line-height: 1.7;
        }

        .login-alert {
            border: 1px solid #fecaca;
            border-radius: 1rem;
            background: #fef2f2;
            color: #991b1b;
            padding: 0.9rem 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.92rem;
        }

        .login-alert ul {
            margin: 0;
            padding-left: 1.1rem;
        }

        .login-label {
            display: block;
            margin-bottom: 0.55rem;
            color: #374151;
            font-size: 0.92rem;
            font-weight: 600;
        }

        .login-input {
            width: 100%;
            min-height: 3.35rem;
            border: 1px solid var(--login-border);
            border-radius: 1rem;
            background: var(--login-soft);
            color: #111827;
            font-size: 1rem;
            padding: 0.9rem 1rem;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }

        .login-input:focus {
            outline: none;
            border-color: var(--login-primary);
            background: #fff;
            box-shadow: 0 0 0 0.22rem rgba(37, 99, 235, 0.16);
        }

        .login-button {
            width: 100%;
            min-height: 3.35rem;
            border: 0;
            border-radius: 1rem;
            background: linear-gradient(135deg, var(--login-primary), var(--login-primary-dark));
            color: #fff;
            font-weight: 700;
            letter-spacing: 0.01em;
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.28);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .login-button:hover,
        .login-button:focus {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 18px 34px rgba(37, 99, 235, 0.34);
        }

        .login-help {
            margin-top: 1.4rem;
            color: #9ca3af;
            font-size: 0.86rem;
            text-align: center;
        }

        @media (max-width: 991.98px) {
            .login-page {
                align-items: flex-start;
                padding: 1rem;
            }

            .login-shell {
                max-width: 480px;
                border-radius: 1.5rem;
            }

            .login-hero {
                display: none;
            }

            .login-form-wrap {
                min-height: calc(100vh - 2rem);
                padding: 2rem 1.25rem;
            }

            .mobile-brand {
                display: block;
            }

            .form-title,
            .form-subtitle {
                text-align: center;
            }

            .form-title {
                font-size: 1.65rem;
            }
        }

        @media (max-width: 375px) {
            .login-page {
                padding: 0;
                background: #fff;
            }

            .login-shell {
                min-height: 100vh;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .login-form-wrap {
                min-height: 100vh;
                padding: 1.5rem 1rem;
            }
        }
    </style>
</head>

<body id="kt_body" class="quick-panel-right demo-panel-right offcanvas-right header-fixed subheader-enabled page-loading">
    <main class="login-page">
        <section class="login-shell">
            <div class="row no-gutters">
                <aside class="col-lg-6 d-none d-lg-block">
                    <div class="login-hero">
                        <img src="{{ asset('media/logos/uangpas.png') }}" class="brand-logo" alt="POS Uang Pas">
                        <h1 class="hero-title">Kelola transaksi lebih cepat dan rapi.</h1>
                        <p class="hero-copy">
                            POS Uang Pas membantu petugas memantau transaksi, topup, dan laporan harian dalam satu dashboard.
                        </p>
                        <img src="{{ asset('media/svg/illustrations/login-visual-1.svg') }}" class="hero-illustration" alt="">
                    </div>
                </aside>

                <section class="col-12 col-lg-6">
                    <div class="login-form-wrap">
                        <div class="login-form-card">
                            <div class="mobile-brand">
                                <img src="{{ asset('media/logos/uangpas.png') }}" alt="POS Uang Pas">
                            </div>

                            <h2 class="form-title">Masuk Aplikasi</h2>
                            <p class="form-subtitle">Gunakan akun yang sudah terdaftar untuk mengakses dashboard POS Uang Pas.</p>

                            @if ($errors->any())
                                <div class="login-alert" role="alert">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form class="form" novalidate="novalidate" id="kt_login_signin_form" action="{{ route('login') }}" method="POST">
                                @csrf

                                <div class="form-group mb-5">
                                    <label class="login-label" for="email">Email</label>
                                    <input id="email" type="email" class="login-input" value="{{ old('email') }}"
                                        placeholder="contoh@email.com" name="email" autocomplete="email" required autofocus>
                                </div>

                                <div class="form-group mb-6">
                                    <label class="login-label" for="password">Password</label>
                                    <input id="password" type="password" class="login-input" placeholder="Masukkan password"
                                        name="password" autocomplete="current-password" required>
                                </div>

                                <button type="submit" id="kt_login_signin_submit" class="login-button">
                                    Sign In
                                </button>
                            </form>

                            <p class="login-help">Pastikan email dan password sesuai dengan akun admin Anda.</p>
                        </div>
                    </div>
                </section>
            </div>
        </section>
    </main>

    <script>
        var KTAppSettings = {
            "breakpoints": {
                "sm": 576,
                "md": 768,
                "lg": 992,
                "xl": 1200,
                "xxl": 1200
            },
            "colors": {
                "theme": {
                    "base": {
                        "white": "#ffffff",
                        "primary": "#6993FF",
                        "secondary": "#E5EAEE",
                        "success": "#1BC5BD",
                        "info": "#8950FC",
                        "warning": "#FFA800",
                        "danger": "#F64E60",
                        "light": "#F3F6F9",
                        "dark": "#212121"
                    },
                    "light": {
                        "white": "#ffffff",
                        "primary": "#E1E9FF",
                        "secondary": "#ECF0F3",
                        "success": "#C9F7F5",
                        "info": "#EEE5FF",
                        "warning": "#FFF4DE",
                        "danger": "#FFE2E5",
                        "light": "#F3F6F9",
                        "dark": "#D6D6E0"
                    },
                    "inverse": {
                        "white": "#ffffff",
                        "primary": "#ffffff",
                        "secondary": "#212121",
                        "success": "#ffffff",
                        "info": "#ffffff",
                        "warning": "#ffffff",
                        "danger": "#ffffff",
                        "light": "#464E5F",
                        "dark": "#ffffff"
                    }
                },
                "gray": {
                    "gray-100": "#F3F6F9",
                    "gray-200": "#ECF0F3",
                    "gray-300": "#E5EAEE",
                    "gray-400": "#D6D6E0",
                    "gray-500": "#B5B5C3",
                    "gray-600": "#80808F",
                    "gray-700": "#464E5F",
                    "gray-800": "#1B283F",
                    "gray-900": "#212121"
                }
            },
            "font-family": "Poppins"
        };
    </script>
    <!--begin::Global Theme Bundle(used by all pages)-->
    <script src="{{ asset('plugins/global/plugins.bundle.js?v=7.0.6') }}"></script>
    <script src="{{ asset('plugins/custom/prismjs/prismjs.bundle.js?v=7.0.6') }}"></script>
    <script src="{{ asset('js/scripts.bundle.js?v=7.0.6') }}"></script>
    <!--end::Global Theme Bundle-->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
        integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
    </script>
</body>

</html>
