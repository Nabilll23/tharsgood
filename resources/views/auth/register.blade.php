
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | THARSGOOD</title>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: #111;
            font-family: Inter, sans-serif;
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: #eeeae1;
            padding: 40px;
        }

        .logo {
            font-family: Anton, sans-serif;
            font-size: 42px;
            text-align: center;
        }

        .logo span { color: #f05a24; }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 11px;
            margin: 8px 0 30px;
            letter-spacing: 2px;
        }

        h2 {
            font-family: Anton, sans-serif;
            font-size: 28px;
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            margin: 17px 0 8px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ccc;
            background: white;
        }

        button {
            width: 100%;
            padding: 15px;
            margin-top: 25px;
            border: none;
            background: #f05a24;
            color: white;
            font-weight: 900;
            cursor: pointer;
        }

        .error {
            color: #b42318;
            font-size: 11px;
            margin-top: 7px;
        }

        .bottom {
            text-align: center;
            font-size: 12px;
            margin-top: 23px;
        }

        a { color: #f05a24; font-weight: 800; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">THARS<span>GOOD.</span></div>
        <div class="subtitle">BUILT FOR THE STREETS</div>

        <h2>CREATE ACCOUNT</h2>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <label>FULL NAME</label>
            <input type="text" name="name"
                value="{{ old('name') }}"
                placeholder="Your full name" required>

            <label>EMAIL ADDRESS</label>
            <input type="email" name="email"
                value="{{ old('email') }}"
                placeholder="your@email.com" required>

            <label>PASSWORD</label>
            <input type="password" name="password"
                placeholder="Minimum 8 characters" required>

            <label>CONFIRM PASSWORD</label>
            <input type="password" name="password_confirmation"
                placeholder="Repeat your password" required>

            <button type="submit">CREATE ACCOUNT ↗</button>
        </form>

        <div class="bottom">
            Sudah punya akun?
            <a href="{{ url('/login') }}">Login</a>
        </div>

        <div class="bottom">
            <a href="{{ url('/') }}">← KEMBALI KE HOME</a>
        </div>
    </div>
</body>
</html>
