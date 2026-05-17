<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombres  = trim($_POST['nombres']  ?? '');
    $correo   = trim($_POST['correo']   ?? '');
    $usuario  = trim($_POST['usuario']  ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($nombres) || empty($correo) || empty($usuario) || empty($password)) {
        $error = 'Por favor completa todos los campos.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'Ingresa un correo electrónico válido.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Morales Tech – Crear cuenta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="registro-body">

    <!-- Panel izquierdo -->
    <div class="panel-left reg-panel-left">

        <img src="img/logo5.png" alt="Morales Tech" class="logo-panel">

        <div class="reg-slogan">
            <h1>Transformamos la asistencia técnica.</h1>
            <p>Crea tu cuenta para solicitar servicios de soporte técnico y hacer seguimiento de tus solicitudes.</p>
        </div>

        <div class="reg-illustration">
            <img src="img/registro.png" alt="Ilustración Morales Tech">
        </div>

    </div>

    <!-- Panel derecho -->
    <div class="panel-right">
        <div class="form-box">

            <h2 class="reg-title">Crear cuenta</h2>
            <p class="subtitle">Únete a nuestra plataforma de soporte técnico.</p>

            <?php if ($error): ?>
                <div class="error-msg"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">

                <label class="field-label" for="nombres">Nombres completos</label>
                <div class="input-wrap reg-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <input type="text" id="nombres" name="nombres"
                           placeholder="Ej. Esteban Carmona"
                           value="<?= htmlspecialchars($_POST['nombres'] ?? '') ?>"
                           autocomplete="name">
                </div>

                <label class="field-label" for="correo">Correo electrónico</label>
                <div class="input-wrap reg-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input type="email" id="correo" name="correo"
                           placeholder="usuario@gmail.com"
                           value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>"
                           autocomplete="email">
                </div>

                <label class="field-label" for="usuario">Usuario</label>
                <div class="input-wrap reg-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"/>
                            <path d="M16 8v-2a4 4 0 0 0-8 0v2"/>
                            <path d="M12 16v6"/>
                            <path d="M8 18h8"/>
                        </svg>
                    </span>
                    <input type="text" id="usuario" name="usuario"
                           placeholder="Ingrese nombre de usuario"
                           value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
                           autocomplete="username">
                </div>

                <label class="field-label" for="reg-password">Contraseña</label>
                <div class="input-wrap reg-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input type="password" id="reg-password" name="password"
                           placeholder="Mínimo 6 caracteres"
                           autocomplete="new-password">
                    <button type="button" class="toggle-pw" onclick="togglePassword('reg-password','reg-icon-eye-closed','reg-icon-eye-open')" title="Mostrar/ocultar contraseña">
                        <svg id="reg-icon-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                        <svg id="reg-icon-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                <button type="submit" class="btn-registro">Crear cuenta</button>

            </form>

            <p class="register-link">
                ¿Ya tienes una cuenta? <a href="login.php">Iniciar sesión</a>
            </p>

        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
