<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Error')</title>
    <style>
        body {
            font-family: 'Segoe UI', 'Fira Sans', 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            margin: 0;
            min-height: 100vh;
            color: #eef2f5;
        }

        .center-box {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-card {
            background: rgba(30, 41, 59, .98);
            border-radius: 1.5rem;
            box-shadow: 0 6px 24px rgba(20, 30, 70, .12);
            padding: 2.5rem 2.5rem 2rem 2.5rem;
            max-width: 395px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: box-shadow 0.3s;
        }

        .status-circle {
            background: linear-gradient(135deg, #389cff 60%, #21a1c3 100%);
            border-radius: 9999px;
            width: 95px;
            height: 95px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 2.3rem;
            color: #fff;
            position: relative;
        }

        .status-circle .icon {
            position: absolute;
            font-size: 2.7rem;
            right: -22px;
            top: -22px;
            opacity: 0.22;
        }

        .error-message {
            text-align: center;
            font-size: 1.15rem;
            margin-top: 1.7rem;
            letter-spacing: .06em;
            color: #9fb5d1;
        }

        .btns {
            margin-top: 2.7rem;
            display: flex;
            justify-content: center;
            gap: 1rem;
            width: 100%;
        }

        .err-btn {
            padding: .75rem 2.2rem;
            border-radius: .75rem;
            border: none;
            font-size: 1.03rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .23s, box-shadow .23s, color .23s;
            display: flex;
            align-items: center;
            gap: .7em;
            box-shadow: 0 2px 8px #22325533;
        }

        .err-btn.logout {
            background: linear-gradient(90deg, #ef4444, #f87171);
            color: #fff;
        }

        .err-btn.logout:hover {
            background: #e11d48;
        }

        .err-btn.back {
            background: linear-gradient(90deg, #2563eb, #1e40af);
            color: #f0f9ff;
        }

        .err-btn.back:hover {
            background: #0e1742;
            color: #85c6ff;
        }

        .logo-svg {
            height: 48px;
            width: 48px;
            margin-bottom: 1.25rem;
            fill: #38bdf8;
            display: inline-block;
        }

        @media (max-width: 500px) {
            .error-card {
                padding: 1.1rem
            }
        }
    </style>
</head>

<body>
    <div class="center-box">
        <div class="error-card">

            <!-- Example Logo/Icon above -->
            <svg class="logo-svg" viewBox="0 0 48 48" width="48" height="48">
                <circle cx="24" cy="24" r="23" stroke="#1e40af" stroke-width="3" fill="none" />
                <path d="M24 10V29M24 38h.02" stroke="#38bdf8" stroke-width="4" stroke-linecap="round" />
            </svg>

            <div class="status-circle">
                @yield('code')
                {{-- Optional big icon for status --}}
                @if (trim($__env->yieldContent('code')) == '403')
                    <!-- Lock Icon for 403 -->
                    <span class="icon" title="Forbidden">
                        <svg fill="#fff" width="44" height="44" viewBox="0 0 24 24" style="opacity:.22">
                            <path
                                d="M12 12a2 2 0 1 0-2-2v2h2zm0-8a6 6 0 0 1 6 6v3h1a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1h1V10a6 6 0 0 1 6-6zm4 9V10a4 4 0 1 0-8 0v3h8z" />
                        </svg>
                    </span>
                @else
                    <!-- Info/arrow icon for others -->
                    <span class="icon" title="Error">
                        <svg fill="#fff" width="44" height="44" viewBox="0 0 24 24" style="opacity:.18">
                            <path d="M11.001 10h2v5h-2zm0 7h2v2h-2z" />
                            <path
                                d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z" />
                        </svg>
                    </span>
                @endif
            </div>

            <div class="error-message">
                @yield('message')
            </div>

            <div class="btns">
                @if (trim($__env->yieldContent('code')) == '403')
                    <!-- Logout/login button -->
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="err-btn logout">
                            <svg fill="#fff" height="20" width="20" viewBox="0 0 24 24">
                                <path
                                    d="M13.293 17.293a.999.999 0 1 0 1.414 1.414l5-5a.999.999 0 0 0 0-1.414l-5-5a.999.999 0 1 0-1.414 1.414L16.586 11H7a1 1 0 1 0 0 2h9.586l-3.293 3.293z" />
                            </svg>
                            Session Ended. Go To Login
                        </button>
                    </form>
                    <button type="button" class="err-btn back"
                        onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ url('/') }}';">
                        <svg fill="#fff" height="20" width="20" viewBox="0 0 24 24">
                            <path
                                d="M11.293 18.707a1 1 0 0 1-1.414 0l-6-6a1 1 0 0 1 0-1.414l6-6a1 1 0 1 1 1.414 1.414L7.414 11H19a1 1 0 1 1 0 2H7.414l3.879 3.879a1 1 0 0 1 0 1.415z" />
                        </svg>
                        Go Back
                    </button>
                    <script>
                        // Optional: Clear frontend session (for SPA-like apps)
                        if (window.sessionStorage) sessionStorage.clear();
                        if (window.localStorage) localStorage.clear();
                    </script>
                @else
                    <!-- For other errors, "Go Back" button -->
                    <button type="button" class="err-btn back"
                        onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ url('/') }}';">
                        <svg fill="#fff" height="20" width="20" viewBox="0 0 24 24">
                            <path
                                d="M11.293 18.707a1 1 0 0 1-1.414 0l-6-6a1 1 0 0 1 0-1.414l6-6a1 1 0 1 1 1.414 1.414L7.414 11H19a1 1 0 1 1 0 2H7.414l3.879 3.879a1 1 0 0 1 0 1.415z" />
                        </svg>
                        Go Back
                    </button>
                @endif
            </div>
        </div>
    </div>
</body>

</html>
