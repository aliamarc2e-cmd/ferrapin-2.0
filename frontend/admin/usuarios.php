<?php
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/middleware/auth.php';
verificarAdmin();
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<section class="admin">
    <h2>Usuarios Registrados</h2>
    <table class="tabla" id="tablaUsuarios">
        <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Fecha Registro</th></tr></thead>
        <tbody></tbody>
    </table>
</section>

<script>
$(document).ready(function() {
    $.getJSON('/backend/api/admin/usuarios.php')
        .done(function(usuarios) {
            var html = '';
            usuarios.forEach(function(u) {
                html += '<tr>';
                html += '<td>' + u.id_usuario + '</td>';
                html += '<td>' + u.nombre + '</td>';
                html += '<td>' + u.email + '</td>';
                html += '<td>' + u.rol.charAt(0).toUpperCase() + u.rol.slice(1) + '</td>';
                html += '<td>' + u.created_at + '</td>';
                html += '</tr>';
            });
            $('#tablaUsuarios tbody').html(html);
        });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
