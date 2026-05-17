$(document).ready(function() {
    $('#menuToggle').click(function() {
        $('#navMenu').toggleClass('active');
    });

    $('#cerrarSesion').click(function(e) {
        e.preventDefault();
        $.post('/backend/api/auth/cerrar_sesion.php')
            .done(function() {
                window.location.href = '/frontend/index.php';
            });
    });
});
