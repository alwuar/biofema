<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Entrar · Panel Biofema</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-bio-green-700 p-5 font-sans text-ink antialiased">
    <form method="POST" action="{{ route('admin.login') }}" class="card flex w-full max-w-sm flex-col gap-5 p-8">
        @csrf
        <img src="{{ asset('images/biofema.png') }}" alt="Biofema" class="h-9 w-auto self-start">
        <div>
            <p class="text-sm text-muted-2">Panel del administrador</p>
            <h1 class="mt-1 font-display text-2xl font-bold">Iniciar sesión</h1>
        </div>
        <label class="field">Correo<input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
        <label class="field">Contraseña<input class="input" type="password" name="password" required autocomplete="current-password"></label>
        @error('email')<p class="error">{{ $message }}</p>@enderror
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="accent-bio-green"> Recordarme</label>
        <button class="btn-primary">Entrar</button>
    </form>
</body>
</html>
