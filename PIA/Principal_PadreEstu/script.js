const menuToggle = document.getElementById('menu-toggle');
const offcanvasMenu = document.getElementById('offcanvas-menu');

// Función para alternar la visibilidad del menú
menuToggle.addEventListener('click', function(event) {
    event.stopPropagation(); // Evita que el clic se propague al documento
    document.body.classList.toggle('open');
});

// Función para cerrar el menú si se hace clic fuera de él
document.addEventListener('click', function(event) {
    const isClickInsideMenu = offcanvasMenu.contains(event.target);
    const isClickOnToggle = menuToggle.contains(event.target);
    
    if (!isClickInsideMenu && !isClickOnToggle) {
        document.body.classList.remove('open');
    }
});