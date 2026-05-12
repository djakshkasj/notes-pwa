<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0f172a">
    <title>Login</title>
    <style>
        :root {
            --primary: #2153ff;
            --primary-2: #0c2f8a;
            --surface: rgba(255, 255, 255, 0.92);
            --text: #1e2024;
            --muted: #636f86;
            --shadow: 0 22px 60px rgba(15, 27, 79, 0.18);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top left, rgba(33, 83, 255, 0.65), transparent 52%),
                        linear-gradient(180deg, #eaf4ff 0%, #f3f9ff 50%, #ffffff 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
            color: var(--text);
        }

        .page-wrap {
            width: 100%;
            max-width: 460px;
        }

        .weather-card {
            background: linear-gradient(90deg, #89f7fe 0%, #66a6ff 100%);
            border-radius: 14px;
            padding: 18px 22px;
            box-shadow: 0 14px 36px rgba(34,49,80,0.14);
            text-align: center;
            margin-bottom: 18px;
            color: #ffffff;
            border: 1px solid rgba(255,255,255,0.12);
        }

        .weather-card h5 { margin: 0 0 8px; font-weight: 700; color: rgba(255,255,255,0.95); }
        .weather-temp { font-size: 2.1rem; font-weight: 700; color: #ffffff; margin-bottom: 6px; text-shadow: 0 2px 6px rgba(0,0,0,0.18); }
        .weather-desc { color: rgba(255,255,255,0.92); text-transform: capitalize; font-size: 0.95rem; }

        .card {
            width: 100%;
            background: var(--surface);
            border-radius: 18px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .hero {
            background: linear-gradient(145deg, rgba(33, 83, 255, 0.12), rgba(255, 255, 255, 0.4));
            padding: 28px 22px 20px;
            text-align: center;
        }

        .hero h1 { margin: 0; font-size: 1.4rem; color: var(--primary-2); }
        .hero p { margin: 8px 0 0; color: var(--muted); font-size: 0.95rem; }

        .form { padding: 20px 22px 26px; }

        .field { display: flex; flex-direction: column; gap: 8px; margin-bottom: 12px; }
        .field label { font-size: 0.85rem; color: var(--muted); }
        .field input { padding: 12px 12px; border-radius: 10px; border: 1px solid rgba(99,111,134,0.18); }

        .btn { width: 100%; padding: 12px; border-radius: 10px; border: none; background: linear-gradient(90deg, var(--primary), var(--primary-2)); color: #fff; font-weight: 700; cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease; }

        .btn:hover { transform: translateY(-1px); box-shadow: 0 10px 20px rgba(33, 83, 255, 0.18); }

        .btn-secondary { background: linear-gradient(90deg, #6875f5, #4f5fd6); }

        .btn + .btn { margin-top: 12px; }

        .footer { margin-top: 16px; text-align: center; color: var(--muted); font-size: 0.9rem; }

        @media (max-width: 420px) {
            .weather-temp { font-size: 1.6rem; }
            .weather-card { padding: 14px; }
            .hero { padding: 20px 16px; }
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div id="weather-wrap">
            <div class="weather-card" id="weather">
                @if(isset($weather))
                    <h5>{{ $weather['city'] }}</h5>
                    <div class="weather-temp">{{ $weather['temp'] }}°C</div>
                    <div class="weather-desc">{{ $weather['description'] }}</div>
                @else
                    <div>Loading weather...</div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="hero">
                <h1>Login</h1>
                <p>Welcome back — you’ve been missed!</p>
            </div>

            <div class="form">
                @if(session('success'))
                    <p style="color: #1f7a4a; text-align: center; margin: 0 0 12px;">{{ session('success') }}</p>
                @endif

                @if($errors->has('email'))
                    <p style="color: #c72e2e; text-align: center; margin: 0 0 12px;">{{ $errors->first('email') }}</p>
                @endif

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Email" required />
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" placeholder="Password" required />
                    </div>

                    <button type="submit" class="btn">Login</button>
                </form>
                <br>

                <button id="installBtn"
                    class="btn btn-secondary w-100 mt-3 fw-semibold"
                    style="display:none;">
                    Install App
                </button>

                <div class="footer">Don’t have an account? <a href="{{ route('register') }}">Create new account</a></div>
            </div>


                
        </div>
    </div>

    <script>
        async function loadWeather() {
            try {
                const res = await fetch('/weather');
                if (!res.ok) return;
                const data = await res.json();

                const el = document.getElementById('weather');
                if (!el) return;

                el.innerHTML = `
                    <h5>${data.name}</h5>
                    <div class="weather-temp">${Math.round(data.main.temp * 10) / 10}°C</div>
                    <div class="weather-desc">${data.weather[0].description}</div>
                `;
            } catch (error) {
                console.error('Weather load failed', error);
            }
        }

        loadWeather();
        setInterval(loadWeather, 60000);

        const installBtn = document.getElementById('installBtn');
        let deferredPrompt;

        if (installBtn) {
            window.addEventListener('beforeinstallprompt', (event) => {
                event.preventDefault();
                deferredPrompt = event;
                installBtn.style.display = 'block';
            });

            installBtn.addEventListener('click', async () => {
                if (!deferredPrompt) {
                    return;
                }

                deferredPrompt.prompt();
                const choiceResult = await deferredPrompt.userChoice;

                deferredPrompt = null;
                installBtn.style.display = 'none';

                if (choiceResult.outcome === 'accepted') {
                    console.log('PWA install accepted');
                } else {
                    console.log('PWA install dismissed');
                }
            });

            window.addEventListener('appinstalled', () => {
                installBtn.style.display = 'none';
            });
        }
    </script>
</body>
</html>
