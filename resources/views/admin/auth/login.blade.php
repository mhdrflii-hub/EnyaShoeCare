<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - EnyaShoeCare</title>
    @vite(['resources/css/admin.css'])
</head>
<body>
<main style="display:grid;min-height:100vh;place-items:center;padding:24px">
    <section class="admin-panel" style="width:min(440px,100%);padding:30px">
        <a class="admin-brand" style="display:block;padding:0 0 22px;color:#101927" href="{{ route('home') }}">Enya<span>ShoeCare</span></a>
        <h1 style="margin:0 0 8px;font-size:26px">Login Administrator</h1>
        <p style="margin:0 0 22px;color:#738095;line-height:1.6">Masuk untuk mengelola konten website EnyaShoeCare.</p>
        @if (session('success'))
            <div class="admin-flash" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="admin-errors" role="alert">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('admin.login.store') }}" method="POST">
            @csrf
            <div class="admin-field">
                <label for="email">Email</label>
                <input class="admin-input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            </div>
            <div class="admin-field">
                <label for="password">Password</label>
                <input class="admin-input" id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <button class="admin-button" type="submit" style="width:100%;margin-top:5px">Masuk</button>
        </form>
        <a href="{{ route('home') }}" style="display:block;margin-top:18px;color:#0788aa;text-align:center;text-decoration:none">Kembali ke website</a>
    </section>
</main>
</body>
</html>
