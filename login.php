<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($usuario) || empty($password)) {
        $error = 'Por favor completa todos los campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Morales Tech – Iniciar sesión</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Panel izquierdo -->
    <div class="panel-left">
        <div class="circles">
            <div class="circle circle-1"></div>
            <div class="circle circle-2"></div>
            <div class="circle circle-3"></div>
        </div>

        <img src="img/logo5.png" alt="Morales Tech" class="logo-panel">

        <div class="slogan">
            <h1>Precisión<br>en cada <em>solución.</em></h1>
            <p>Accede a tu cuenta para gestionar tus servicios de soporte técnico y hacer seguimiento de tus tickets con la rapidez que el mercado peruano exige.</p>

            <div class="card">
                <img src="img/taller.png" alt="Taller técnico Morales Tech">
                <div class="card-footer">
                    <div class="avatars">
                        <img src="https://i.pravatar.cc/40?img=11" alt="">
                        <img src="https://i.pravatar.cc/40?img=12" alt="">
                        <img src="https://i.pravatar.cc/40?img=13" alt="">
                    </div>
                    <p>+500 equipos reparados por<br>nuestros especialistas</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel derecho -->
    <div class="panel-right">
        <div class="form-box">

            <img class="brand-icon" src="img/logo1.png" alt="Morales Tech">

            <h2>Iniciar sesión</h2>
            <p class="subtitle">Ingresa tus credenciales para continuar</p>

            <?php if ($error): ?>
                <div class="error-msg"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">

                <label class="field-label" for="usuario">Correo electrónico</label>
                <div class="input-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input
                        type="email"
                        id="usuario"
                        name="usuario"
                        placeholder="usuario@gmail.com"
                        autocomplete="email"
                    >
                </div>

                <label class="field-label" for="password">Contraseña</label>
                <div class="input-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingrese su contraseña"
                        autocomplete="current-password"
                    >
                    <button type="button" class="toggle-pw" onclick="togglePassword('password','icon-eye-closed','icon-eye-open')" title="Mostrar/ocultar contraseña">
                        <svg id="icon-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                        <svg id="icon-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                <a href="recuperar.php" class="forgot">¿Olvidaste tu contraseña?</a>

                <button type="submit" class="btn-login">Iniciar sesión</button>
            </form>

            <p class="register-link">
                ¿No tienes una cuenta? <a href="registro.php">Registrarse</a>
            </p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
