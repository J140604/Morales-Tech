/* ── Scroll spy: resalta el link del navbar según la sección visible ── */
(function () {
    const sections = ['servicios', 'metodologia', 'por-que'];
    const links = {};

    sections.forEach(id => {
        links[id] = document.querySelector(`.nav-links a[href="#${id}"]`);
    });

    function setActive(id) {
        sections.forEach(s => links[s] && links[s].classList.remove('active'));
        if (id && links[id]) links[id].classList.add('active');
    }

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) setActive(entry.target.id);
        });
    }, { threshold: 0.35 });

    sections.forEach(id => {
        const el = document.getElementById(id);
        if (el) observer.observe(el);
    });

    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', function () {
            document.querySelectorAll('.nav-links a').forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });
})();

/* ── Modales de autenticación (login / registro) ── */
function openAuthModal(id) {
    document.getElementById(id).classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeAuthModal(id, e) {
    if (e && e.target !== document.getElementById(id)) return;
    document.getElementById(id).classList.remove('active');
    document.body.style.overflow = '';
}

function switchAuthModal(closeId, openId) {
    document.getElementById(closeId).classList.remove('active');
    document.getElementById(openId).classList.add('active');
}

/* ── Modal de aviso para cotizar (requiere sesión) ── */
function openLoginModal(e) {
    if (e) e.preventDefault();
    document.getElementById('loginModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLoginModal(e) {
    if (e && e.target !== document.getElementById('loginModal')) return;
    document.getElementById('loginModal').classList.remove('active');
    document.body.style.overflow = '';
}

/* ── Toggle mostrar / ocultar contraseña ── */
function togglePassword(inputId, closedIconId, openIconId) {
    const input     = document.getElementById(inputId);
    const eyeClosed = document.getElementById(closedIconId);
    const eyeOpen   = document.getElementById(openIconId);
    if (input.type === 'password') {
        input.type              = 'text';
        eyeClosed.style.display = 'none';
        eyeOpen.style.display   = 'block';
    } else {
        input.type              = 'password';
        eyeClosed.style.display = 'block';
        eyeOpen.style.display   = 'none';
    }
}

/* ── Cerrar cualquier modal con la tecla Escape ── */
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeLoginModal();
        ['authLoginModal', 'authRegistroModal'].forEach(id => closeAuthModal(id));
    }
});
