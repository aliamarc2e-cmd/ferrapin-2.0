<?php
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/middleware/auth.php';
verificarAdmin();
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<section class="admin">
    <h2>Gestión de Pedidos</h2>
    <table class="tabla" id="tablaPedidos">
        <thead><tr><th>Nº</th><th>Usuario</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody></tbody>
    </table>
</section>

<script>
function cargarPedidos() {
    $.getJSON('/backend/api/admin/pedidos.php')
        .done(function(pedidos) {
            var html = '';
            pedidos.forEach(function(p) {
                html += '<tr>';
                html += '<td>#' + p.id_pedido + '</td>';
                html += '<td>' + p.usuario_nombre + '</td>';
                html += '<td>' + p.fecha + '</td>';
                html += '<td>' + parseFloat(p.total).toFixed(2) + ' €</td>';
                html += '<td><span class="estado ' + p.estado + '">' + p.estado.charAt(0).toUpperCase() + p.estado.slice(1) + '</span></td>';
                html += '<td>';
                html += '<select class="cambio-estado" data-id="' + p.id_pedido + '">';
                var estados = ['pendiente', 'confirmado', 'enviado', 'entregado', 'cancelado'];
                estados.forEach(function(e) {
                    html += '<option value="' + e + '"' + (p.estado === e ? ' selected' : '') + '>' + e.charAt(0).toUpperCase() + e.slice(1) + '</option>';
                });
                html += '</select>';
                html += '</td></tr>';
            });
            $('#tablaPedidos tbody').html(html);
        });
}

$(document).ready(function() {
    cargarPedidos();

    $(document).on('change', '.cambio-estado', function() {
        var id = $(this).data('id');
        var estado = $(this).val();
        $.ajax({
            url: '/backend/api/admin/pedidos.php',
            method: 'PUT',
            data: JSON.stringify({ id_pedido: id, estado: estado }),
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
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
