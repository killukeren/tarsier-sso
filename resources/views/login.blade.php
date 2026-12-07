<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TarsierSSO — Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/login.tsx'], 'vendor/tarsier-sso')
</head>
<body class="bg-background text-foreground antialiased">
    <div
        id="sso-login-root"
        data-csrf="{{ csrf_token() }}"
        data-login-url="{{ url('/login') }}"
        data-portal-url="{{ url('/') }}"
        data-email="{{ old('email', '') }}"
        data-error="{{ $errors->first('email') ?? '' }}"
        data-status="{{ session('status') ?? '' }}"
    ></div>
</body>
</html>
