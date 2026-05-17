<?php
require_once __DIR__ . '/../backend/config/session.php';
require_once __DIR__ . '/../backend/middleware/auth.php';
verificarAuth();
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<section class="perfil">
    <h2>Mi Perfil</h2>
    <div class="perfil-grid">
        <div class="perfil-datos">
            <h3>Datos Personales</h3>
            <form id="formPerfil">
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Datos</button>
            </form>
        </div>
        <div class="perfil-pedidos">
            <h3>Mis Pedidos</h3>
            <div id="listaPedidos">
                <p class="loading">Cargando pedidos...</p>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    $.getJSON('/backend/api/auth/perfil.php')
        .done(function(u) {
            $('#nombre').val(u.nombre);
            $('#email').val(u.email);
        });

    $('#formPerfil').submit(function(e) {
        e.preventDefault();
        var data = {
            nombre: $('#nombre').val(),
            email: $('#email').val()
        };
        $.ajax({
            url: '/backend/api/auth/perfil.php',
            method: 'PUT',
            data: JSON.stringify(data),
            contentType: 'application/json',
            success: function(resp) {
                alert(resp.mensaje);
            },
            error: function(xhr) {
                var err = xhr.responseJSON || { error: 'Error' };
                alert(err.error);
            }
        });
    });

    $.getJSON('/backend/api/pedidos/listar.php')
        .done(function(pedidos) {
            var html = '';
            if (pedidos.length === 0) {
                html = '<p>No tienes pedidos aún.</p>';
            } else {
                html += '<table class="tabla"><thead><tr><th>Nº Pedido</th><th>Fecha</th><th>Total</th><th>Estado</th></tr></thead><tbody>';
                pedidos.forEach(function(p) {
                    html += '<tr>';
                    html += '<td>#' + p.id_pedido + '</td>';
                    html += '<td>' + p.fecha + '</td>';
                    html += '<td>' + parseFloat(p.total).toFixed(2) + ' &euro;</td>';
                    html += '<td>' + p.estado.charAt(0).toUpperCase() + p.estado.slice(1) + '</td>';
                    html += '</tr>';
                });
                html += '</tbody></table>';
            }
            $('#listaPedidos').html(html);
        })
        .fail(function() {
            $('#listaPedidos').html('<p>Error al cargar pedidos.</p>');
        });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
