<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Data Instruktur &amp; Coach</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px; background: #f3f5f4; color: #17231d; font: 16px/1.5 system-ui, sans-serif; }
        main { width: min(100%, 420px); padding: 32px; border: 1px solid #dce4df; border-radius: 16px; background: #fff; box-shadow: 0 16px 40px #17231d12; }
        h1 { margin: 0 0 8px; font-size: 1.65rem; }
        p { margin: 0 0 24px; color: #5b6b62; }
        label { display: block; margin: 16px 0 6px; font-weight: 600; }
        input[type="text"], input[type="password"] { width: 100%; padding: 11px 12px; border: 1px solid #cbd6cf; border-radius: 8px; font: inherit; }
        input:focus { outline: 3px solid #18794e33; border-color: #18794e; }
        button { width: 100%; margin-top: 20px; padding: 12px; border: 0; border-radius: 8px; background: #18794e; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
        .remember { display: flex; align-items: center; gap: 8px; margin-top: 14px; font-weight: 400; }
        .error { margin: 0 0 16px; color: #a32121; }
    </style>
</head>
<body>
    <main>
        <h1>Login Admin</h1>
        <p>Masuk untuk menglola data instruktur dan coach.</p>



        <form method="post" action="{{ route('admin.login.store') }}">
           
            <label for="login">Username atau email</label>
            <input id="login" type="text" name="login" value="{{ old('login') }}" autocomplete="username" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Ingat saya
            </label>

            <button type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>