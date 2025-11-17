// Toggle Sidebar con soporte para móviles
document.getElementById('btn-toggle').addEventListener('click', function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (window.innerWidth <= 768) {
        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('active');
    } else {
        sidebar.classList.toggle('collapsed');
    }
});

// Cerrar sidebar al hacer clic en el overlay (móviles)
document.getElementById('sidebarOverlay').addEventListener('click', function () {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.remove('mobile-open');
    this.classList.remove('active');
});

// Manejo responsive mejorado
function handleResponsive() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (window.innerWidth <= 768) {
        sidebar.classList.remove('collapsed');
        if (!sidebar.classList.contains('mobile-open')) {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
        }
    } else {
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('active');
    }
}

// Inicializar y escuchar cambios de tamaño
handleResponsive();
window.addEventListener('resize', handleResponsive);

// Efectos hover mejorados
document.querySelectorAll('.btn, .card, .nav-link').forEach(element => {
    element.addEventListener('mouseenter', function () {
        if (window.innerWidth > 768) {
            this.style.transform = 'translateY(-2px)';
        }
    });

    element.addEventListener('mouseleave', function () {
        this.style.transform = 'translateY(0)';
    });
});

// Para el modal de CREAR
document.addEventListener("DOMContentLoaded", function () {
    // Formatear fecha de hoy
    const hoy = new Date();
    document.getElementById("create_fecha_registro").value =
        hoy.toISOString().slice(0, 19).replace("T", " ");

    // Simular ID autogenerado (opcional)
    document.getElementById("create_id").value = "Autogenerado";

    // Validar solo números en teléfono
    const tel = document.getElementById("telefonoCreate");
    const error = document.getElementById("telefonoError");

    tel.addEventListener("input", function () {
        if (!/^\d*$/.test(tel.value)) {
            tel.value = tel.value.replace(/\D/g, "");
            error.classList.remove("d-none");
        } else {
            error.classList.add("d-none");
        }
    });

});