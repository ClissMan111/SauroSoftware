<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrador — SauroSoftware</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="login-page">

<div class="login-wrapper">
    <div class="login-card-admin">

        <div class="login-brand">
            <div class="login-brand-icon"><i class="fas fa-shield-alt"></i></div>
            <h1>SauroSoftware</h1>
            <p>Panel de Administración</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success" style="margin-bottom:1.5rem;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error" style="margin-bottom:1.5rem;">
                <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Correo electrónico</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="admin@saurosoftware.com"
                       required autofocus>
            </div>

            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password"
                           placeholder="••••••••" required>
                    <button type="button" class="toggle-pass" onclick="toggleAdminPass()" aria-label="Ver contraseña">
                        <i class="fas fa-eye" id="adminEyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember"> Recordarme
                </label>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Ingresar al Panel
            </button>
        </form>

        <div class="login-back">
            <a href="{{ url('/') }}">
                <i class="fas fa-arrow-left"></i> Volver al sitio web
            </a>
        </div>

    </div>
</div>

<script>
function toggleAdminPass() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('adminEyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>
