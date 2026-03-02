<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login • Aplikasi Pengaduan Sarana Prasarana</title>
    <style>
        :root {
            --blue-1: #0b3c8a;
            /* deep */
            --blue-2: #1f6feb;
            /* primary */
            --blue-3: #4aa3ff;
            /* accent */
            --blue-4: #e9f2ff;
            /* soft */
            --text: #0f172a;
            --muted: #64748b;
            --card: #ffffff;
            --danger: #ef4444;
            --radius: 18px;
            --shadow: 0 20px 40px rgba(2, 20, 60, .25);
        }

        * {
            box-sizing: border-box
        }

        html,
        body {
            height: 100%
        }

        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
            color: var(--text);
            background: radial-gradient(1200px 600px at 10% 10%, rgba(74, 163, 255, .25), transparent 60%),
                radial-gradient(1000px 500px at 90% 90%, rgba(31, 111, 235, .25), transparent 60%),
                linear-gradient(135deg, var(--blue-1), var(--blue-2));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .wrapper {
            width: 100%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 28px;
            align-items: stretch;
        }

        .hero {
            border-radius: var(--radius);
            padding: 36px;
            color: white;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(255, 255, 255, .12), rgba(255, 255, 255, .04));
            backdrop-filter: blur(6px);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .18), var(--shadow);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            letter-spacing: .4px
        }

        .logo {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #fff, #dbeafe);
            display: grid;
            place-items: center;
            color: var(--blue-1);
            font-weight: 900
        }

        .title {
            margin: 18px 0 8px;
            font-size: 30px;
            line-height: 1.2;
            font-weight: 800
        }

        .subtitle {
            opacity: .9;
            max-width: 520px
        }

        .school {
            margin-top: 18px;
            font-weight: 700
        }

        .wave {
            position: absolute;
            inset: auto -10% -20% -10%;
            height: 45%;
            background: radial-gradient(60% 100% at 50% 0%, rgba(255, 255, 255, .25), transparent 60%)
        }

        .card {
            background: var(--card);
            border-radius: var(--radius);
            padding: 28px;
            box-shadow: var(--shadow);
            position: relative;
        }

        .card h2 {
            margin: 6px 0 4px;
            font-size: 24px
        }

        .muted {
            color: var(--muted);
            font-size: 14px
        }

        form {
            margin-top: 18px
        }

        .field {
            margin-bottom: 14px
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px
        }

        .input-wrap {
            position: relative
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 44px 14px 14px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            outline: none;
            font-size: 15px;
            transition: .2s ease;
            background: #f8fbff;
        }

        input:focus {
            border-color: var(--blue-2);
            box-shadow: 0 0 0 4px rgba(31, 111, 235, .15);
            background: white
        }

        .toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            padding: 6px;
            border-radius: 10px;
        }

        .toggle:hover {
            background: #eef5ff
        }

        .error {
            display: none;
            color: var(--danger);
            font-size: 13px;
            margin-top: 6px
        }

        .actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 10px 0 14px
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px
        }

        .btn {
            width: 100%;
            padding: 14px 16px;
            border-radius: 14px;
            border: none;
            font-weight: 700;
            letter-spacing: .3px;
            cursor: pointer;
            color: white;
            background: linear-gradient(135deg, var(--blue-2), var(--blue-3));
            box-shadow: 0 10px 20px rgba(31, 111, 235, .35);
            transition: transform .05s ease, box-shadow .2s ease;
        }

        .btn:hover {
            box-shadow: 0 16px 28px rgba(31, 111, 235, .45)
        }

        .btn:active {
            transform: translateY(1px)
        }

        .footer {
            margin-top: 14px;
            text-align: center;
            font-size: 13px;
            color: var(--muted)
        }

        /* Responsive */
        @media (max-width: 900px) {
            .wrapper {
                grid-template-columns: 1fr
            }

            .hero {
                order: 2
            }

            .card {
                order: 1
            }
        }

        @media (max-width: 420px) {
            .title {
                font-size: 24px
            }

            .card {
                padding: 22px
            }
        }

        .notif {
            position: absolute;
            z-index: 9999;
            top: 20px;
            left: 45%;
            text-align: center;
            padding: 10px 30px;
            border-radius: 5px;
            box-shadow: 0px 5px 5px rgba(0, 0, 0, .5);
            background: rgb(255, 138, 138);
            color: rgb(89, 0, 0);
        }

        .notif p {
            margin: 0;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        @if (session('info'))
            <div class="notif">
                <p>{{ session('info') }}</p>
            </div>
        @endif
        <section class="hero">
            <div>
                <div class="badge">
                    <div class="logo">SP</div>
                    <div>Aplikasi Pengaduan</div>
                </div>
                <div class="title">Pengaduan Sarana & Prasarana</div>
                <div class="subtitle">Laporkan kerusakan fasilitas sekolah dengan cepat, transparan, dan terdokumentasi.
                    Sistem membantu sekolah menindaklanjuti laporan secara efisien.</div>
                <div class="school">SMK Purnawarman</div>
            </div>
            <div class="wave"></div>
        </section>

        <section class="card">
            <h2>Masuk ke Sistem</h2>
            <div class="muted">Gunakan email dan kata sandi yang terdaftar.</div>
            <form id="loginForm" method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <input id="email" name="email" type="email" placeholder="nama@sekolah.sch.id"
                            required />
                    </div>
                    <div class="error" id="emailError">Email tidak valid.</div>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input id="password" name="password" type="password" placeholder="Masukkan password"
                            minlength="5" required />
                        <button class="toggle" type="button" aria-label="Tampilkan password" id="togglePwd">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1f6feb"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <div class="error" id="pwdError">Password minimal 5 karakter.</div>
                </div>
                <div class="actions">
                    <label class="remember"><input type="checkbox" name="remember" /> Ingat saya</label>
                    <a class="muted" href="#">Lupa password?</a>
                </div>
                <button class="btn" type="submit">Masuk</button>
            </form>
            <div class="footer">© <span id="year"></span> SMK Purnawarman • Sistem Pengaduan Sarpras</div>
        </section>
    </div>

    <script>
        const form = document.getElementById('loginForm');
        const email = document.getElementById('email');
        const pwd = document.getElementById('password');
        const emailErr = document.getElementById('emailError');
        const pwdErr = document.getElementById('pwdError');
        const toggle = document.getElementById('togglePwd');

        document.getElementById('year').textContent = new Date().getFullYear();

        toggle.addEventListener('click', () => {
            const isPwd = pwd.getAttribute('type') === 'password';
            pwd.setAttribute('type', isPwd ? 'text' : 'password');
            toggle.setAttribute('aria-label', isPwd ? 'Sembunyikan password' : 'Tampilkan password');
        });

        function validate() {
            let ok = true;
            if (!email.checkValidity()) {
                emailErr.style.display = 'block';
                ok = false;
            } else {
                emailErr.style.display = 'none';
            }
            if (!pwd.checkValidity()) {
                pwdErr.style.display = 'block';
                ok = false;
            } else {
                pwdErr.style.display = 'none';
            }
            return ok;
        }

        form.addEventListener('submit', (e) => {
            if (!validate()) {
                e.preventDefault();
            }
        });
    </script>
</body>

</html>
