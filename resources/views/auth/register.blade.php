<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        :root {
            --primary: #2153ff;
            --primary-2: #0c2f8a;
            --surface: rgba(255, 255, 255, 0.92);
            --text: #1e2024;
            --muted: #636f86;
            --shadow: 0 22px 60px rgba(15, 27, 79, 0.18);
        }

        * {
            box-sizing: border-box;
        }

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

        .card {
            width: min(440px, 100%);
            background: var(--surface);
            border-radius: 32px;
            box-shadow: var(--shadow);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr;
        }

        .hero {
            background: linear-gradient(145deg, rgba(33, 83, 255, 0.15), rgba(255, 255, 255, 0.4));
            padding: 48px 32px 32px;
            text-align: center;
        }

        .hero h1 {
            margin: 0;
            font-size: 2.25rem;
            letter-spacing: -0.03em;
            color: var(--primary-2);
        }

        .hero p {
            margin: 12px auto 0;
            color: var(--muted);
            max-width: 320px;
            line-height: 1.5;
            font-size: 0.95rem;
        }

        .form {
            padding: 30px 32px 32px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 16px;
        }

        .field label {
            font-size: 0.85rem;
            color: var(--muted);
        }

        .field input {
            padding: 14px 14px;
            border-radius: 18px;
            border: 1px solid rgba(99, 111, 134, 0.22);
            background: rgba(255, 255, 255, 0.86);
            font-size: 1rem;
            outline: none;
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }

        .field input:focus {
            border-color: rgba(33, 83, 255, 0.75);
            box-shadow: 0 0 0 3px rgba(33, 83, 255, 0.15);
        }

        .btn {
            width: 100%;
            padding: 14px 16px;
            border: none;
            border-radius: 20px;
            background: linear-gradient(90deg, var(--primary), var(--primary-2));
            color: white;
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: transform 160ms ease, filter 160ms ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.05);
        }

        .footer {
            margin-top: 18px;
            text-align: center;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        @media (max-width: 420px) {
            .card {
                border-radius: 24px;
            }

            .hero {
                padding: 34px 24px 24px;
            }

            .form {
                padding: 24px 24px 28px;
            }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="hero">
            <h1>Create account</h1>
            <p>Join now to start saving your notes.</p>
        </div>

        <div class="form">
            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Full name" required />
                    @error('name')
                        <small style="color: #c72e2e;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email" required />
                    @error('email')
                        <small style="color: #c72e2e;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Password" required />
                    @error('password')
                        <small style="color: #c72e2e;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field">
                    <label for="admin_key">Admin Key (optional)</label>
                    <input type="text" id="admin_key" name="admin_key" value="{{ old('admin_key') }}" placeholder="Admin Key (optional)" />
                    @error('admin_key')
                        <small style="color: #c72e2e;">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn">Create account</button>
            </form>

            <div class="footer">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
            </div>
        </div>
    </div>
</body>
</html>