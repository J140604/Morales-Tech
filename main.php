<?php
$login_error    = '';
$registro_error = '';
$open_modal     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['form_login'])) {
        $open_modal = 'authLoginModal';
        $correo   = trim($_POST['usuario']   ?? '');
        $password = $_POST['password'] ?? '';
        if (empty($correo) || empty($password)) {
            $login_error = 'Por favor completa todos los campos.';
        }

    } elseif (isset($_POST['form_registro'])) {
        $open_modal = 'authRegistroModal';
        $nombres  = trim($_POST['nombres']    ?? '');
        $correo   = trim($_POST['correo']     ?? '');
        $usuario  = trim($_POST['usuario_r']  ?? '');
        $password = $_POST['password_r'] ?? '';
        if (empty($nombres) || empty($correo) || empty($usuario) || empty($password)) {
            $registro_error = 'Por favor completa todos los campos.';
        } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $registro_error = 'Ingresa un correo electrónico válido.';
        } elseif (strlen($password) < 6) {
            $registro_error = 'La contraseña debe tener al menos 6 caracteres.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Morales Tech – Soporte técnico profesional</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="main-page">

    <!-- ── Navbar ── -->
    <nav class="navbar">
        <a href="main.php" class="nav-logo">
            <img src="img/logo2.png" alt="Morales Tech">
        </a>
        <ul class="nav-links">
            <li><a href="#servicios">Servicios</a></li>
            <li><a href="#metodologia">Cómo trabajamos</a></li>
            <li><a href="#por-que">Por qué elegirnos</a></li>
        </ul>
        <a href="#" class="btn-nav" onclick="openAuthModal('authLoginModal');return false;">Iniciar sesión</a>
    </nav>

    <!-- ── Hero ── -->
    <section class="hero">
        <div class="hero-content">
            <h1>Soporte técnico<br><strong>profesional</strong> para<br>tus equipos</h1>
            <p>Desde diagnósticos precisos hasta reparaciones de hardware avanzado. Optimizamos su infraestructura tecnológica con estándares de ingeniería de clase mundial.</p>
            <a href="#" class="btn-hero" onclick="openLoginModal(event)">Cotizar servicio</a>
        </div>
        <div class="hero-image">
            <img src="img/tecnico.png" alt="Técnico Morales Tech">
        </div>
    </section>

    <!-- ── Servicios ── -->
    <section class="services-section" id="servicios">
        <p class="section-label">ECOSISTEMA DE SOLUCIONES</p>
        <h2 class="section-title">Infraestructura y Asistencia</h2>

        <div class="services-grid">

            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        <line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>
                    </svg>
                </div>
                <h3>Diagnóstico</h3>
                <p>Análisis exhaustivo de componentes críticos para identificar fallos antes de que ocurran.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                </div>
                <h3>Mantenimiento</h3>
                <p>Limpieza física y optimización térmica para prolongar la vida útil de su hardware.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                    </svg>
                </div>
                <h3>Reparación</h3>
                <p>Intervención técnica especializada en placas base, pantallas y componentes electrónicos.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
                    </svg>
                </div>
                <h3>Software</h3>
                <p>Instalación, configuración y depuración de sistemas operativos y entornos de trabajo.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="9" y="2" width="6" height="6" rx="1"/><rect x="16" y="16" width="6" height="6" rx="1"/><rect x="2" y="16" width="6" height="6" rx="1"/>
                        <path d="M5 16v-4h14v4"/><line x1="12" y1="8" x2="12" y2="12"/>
                    </svg>
                </div>
                <h3>Redes</h3>
                <p>Optimización de conectividad y despliegue de infraestructuras de red seguras.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3z"/><path d="M3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/>
                    </svg>
                </div>
                <h3>Soporte Remoto</h3>
                <p>Resolución inmediata de incidencias lógicas a través de acceso seguro encriptado.</p>
            </div>

        </div>
    </section>

    <!-- ── Metodología ── -->
    <section class="methodology-section" id="metodologia">
        <p class="section-label">METODOLOGÍA</p>
        <h2 class="section-title">Precisión en cada paso</h2>

        <div class="steps-grid">
            <div class="step">
                <div class="step-number">01</div>
                <h3>Registro del cliente</h3>
                <p>Alta en nuestra plataforma para trazabilidad completa de sus equipos.</p>
            </div>
            <div class="step">
                <div class="step-number">02</div>
                <h3>Solicitud del servicio</h3>
                <p>Apertura de incidencia a través de múltiples canales integrados.</p>
            </div>
            <div class="step">
                <div class="step-number">03</div>
                <h3>Evaluación técnica</h3>
                <p>Triaje inicial y diagnóstico especializado presencial o remoto.</p>
            </div>
            <div class="step">
                <div class="step-number">04</div>
                <h3>Atención y Seguimiento</h3>
                <p>Resolución definitiva y cierre de ticket con reporte detallado.</p>
            </div>
        </div>
    </section>

    <!-- ── Diferenciales ── -->
    <section class="diferencial-section" id="por-que">
        <div class="diferencial-left">
            <p class="section-label">DIFERENCIALES</p>
            <h2 class="section-title-dark">Por qué somos el<br>socio ideal para<br>tu IT</h2>
            <p class="diferencial-desc">No solo reparamos, optimizamos ecosistemas digitales completos para potenciar el crecimiento empresarial.</p>
            <blockquote class="diferencial-quote">
                "La tecnología es el motor de tu empresa, nosotros somos los mecánicos de precisión que garantizan que nunca se detenga."
            </blockquote>
        </div>

        <div class="diferencial-right">
            <div class="diferencial-grid">

                <div class="dif-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            <polyline points="16 11 18 13 22 9"/>
                        </svg>
                    </div>
                    <h3>Técnicos Especializados</h3>
                    <p>Personal certificado en hardware y software con actualización tecnológica constante.</p>
                </div>

                <div class="dif-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                            <rect x="14" y="2" width="6" height="6" rx="1"/>
                        </svg>
                    </div>
                    <h3>Atención a Domicilio/Empresas</h3>
                    <p>Nos desplazamos a su ubicación para minimizar el tiempo de inactividad operativo.</p>
                </div>

                <div class="dif-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                            <polyline points="17 6 23 6 23 12"/>
                        </svg>
                    </div>
                    <h3>Seguimiento en Tiempo Real</h3>
                    <p>Consulte el estado de sus reparaciones y tickets desde nuestro portal exclusivo.</p>
                </div>

                <div class="dif-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </div>
                    <h3>Soporte Transparente</h3>
                    <p>Sin sorpresas. Presupuestos detallados y honestidad técnica en cada diagnóstico.</p>
                </div>

            </div>

            <div class="dif-card dif-card-full">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div>
                    <h3>Atención Personalizada</h3>
                    <p>Asignamos un gestor técnico para entender los requerimientos únicos de su flujo de trabajo.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ── CTA ── -->
    <section class="cta-section" id="cta">
        <div class="cta-box">
            <h2>¿Listo para blindar tu tecnología?</h2>
            <p>Únete a cientos de empresas y profesionales que ya confían su infraestructura en manos expertas.</p>
            <div class="cta-buttons">
                <a href="#" class="btn-cta-primary" onclick="openAuthModal('authRegistroModal');return false;">Regístrate y solicita soporte</a>
                <a href="#" class="btn-cta-secondary" onclick="openAuthModal('authLoginModal');return false;">Iniciar sesión</a>
            </div>
        </div>
    </section>

    <!-- ── Footer ── -->
    <footer class="main-footer">
        <div class="footer-left">
            <div class="footer-logo">morales tech</div>
            <p>© 2026 MORALES TECH. TODOS LOS DERECHOS RESERVADOS.</p>
        </div>
        <div class="footer-links">
            <a href="#">PRIVACIDAD</a>
            <a href="#">TÉRMINOS</a>
            <a href="#">CONTACTO</a>
        </div>
    </footer>

    <!-- ── Modal aviso cotización ── -->
    <div class="modal-overlay" id="loginModal" onclick="closeLoginModal(event)">
        <div class="modal-box">
            <button class="modal-close" onclick="closeLoginModal()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
            <div class="modal-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#1558f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <h3>Inicia sesión para continuar</h3>
            <p>Para cotizar un servicio necesitas tener una cuenta activa en Morales Tech.</p>
            <div class="modal-actions">
                <a href="#" class="modal-btn-primary" onclick="closeLoginModal();openAuthModal('authLoginModal');return false;">Iniciar sesión</a>
                <a href="#" class="modal-btn-secondary" onclick="closeLoginModal();openAuthModal('authRegistroModal');return false;">Crear cuenta</a>
            </div>
        </div>
    </div>

    <!-- ── Modal Login ── -->
    <div class="auth-overlay" id="authLoginModal" onclick="closeAuthModal('authLoginModal', event)">
        <div class="auth-box">
            <button class="auth-close" onclick="closeAuthModal('authLoginModal')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>

            <img class="brand-icon" src="img/logo1.png" alt="Morales Tech">
            <h2>Iniciar sesión</h2>
            <p class="subtitle">Ingresa tus credenciales para continuar</p>

            <?php if ($login_error): ?>
                <div class="error-msg"><?= htmlspecialchars($login_error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="form_login" value="1">

                <label class="field-label" for="m-usuario">Correo electrónico</label>
                <div class="input-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input type="email" id="m-usuario" name="usuario" placeholder="usuario@gmail.com" autocomplete="email">
                </div>

                <label class="field-label" for="m-password">Contraseña</label>
                <div class="input-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input type="password" id="m-password" name="password" placeholder="Ingrese su contraseña" autocomplete="current-password">
                    <button type="button" class="toggle-pw" onclick="togglePassword('m-password','m-eye-closed','m-eye-open')">
                        <svg id="m-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                        <svg id="m-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                <a href="#" class="forgot">¿Olvidaste tu contraseña?</a>
                <button type="submit" class="btn-login">Iniciar sesión</button>
            </form>

            <p class="register-link">
                ¿No tienes una cuenta?
                <a href="#" onclick="switchAuthModal('authLoginModal','authRegistroModal');return false;">Registrarse</a>
            </p>
        </div>
    </div>

    <!-- ── Modal Registro ── -->
    <div class="auth-overlay" id="authRegistroModal" onclick="closeAuthModal('authRegistroModal', event)">
        <div class="auth-box">
            <button class="auth-close" onclick="closeAuthModal('authRegistroModal')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>

            <h2 class="reg-title">Crear cuenta</h2>
            <p class="subtitle">Únete a nuestra plataforma de soporte técnico.</p>

            <?php if ($registro_error): ?>
                <div class="error-msg"><?= htmlspecialchars($registro_error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="form_registro" value="1">

                <label class="field-label" for="r-nombres">Nombres completos</label>
                <div class="input-wrap reg-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <input type="text" id="r-nombres" name="nombres" placeholder="Ej. Esteban Carmona" autocomplete="name"
                           value="<?= htmlspecialchars($_POST['nombres'] ?? '') ?>">
                </div>

                <label class="field-label" for="r-correo">Correo electrónico</label>
                <div class="input-wrap reg-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input type="email" id="r-correo" name="correo" placeholder="usuario@gmail.com" autocomplete="email"
                           value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>">
                </div>

                <label class="field-label" for="r-usuario">Usuario</label>
                <div class="input-wrap reg-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <input type="text" id="r-usuario" name="usuario_r" placeholder="Ingrese nombre de usuario" autocomplete="username"
                           value="<?= htmlspecialchars($_POST['usuario_r'] ?? '') ?>">
                </div>

                <label class="field-label" for="r-password">Contraseña</label>
                <div class="input-wrap reg-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input type="password" id="r-password" name="password_r" placeholder="Mínimo 6 caracteres" autocomplete="new-password">
                    <button type="button" class="toggle-pw" onclick="togglePassword('r-password','r-eye-closed','r-eye-open')">
                        <svg id="r-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                        <svg id="r-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                <button type="submit" class="btn-registro">Crear cuenta</button>
            </form>

            <p class="register-link">
                ¿Ya tienes una cuenta?
                <a href="#" onclick="switchAuthModal('authRegistroModal','authLoginModal');return false;">Iniciar sesión</a>
            </p>
        </div>
    </div>

    <?php if ($open_modal): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            openAuthModal('<?= $open_modal ?>');
        });
    </script>
    <?php endif; ?>

    <script src="script.js"></script>
</body>
</html>
