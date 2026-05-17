<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<section class="carrito">
    <h2>Carrito de Compra</h2>
    <div id="carritoContenido">
        <p class="loading">Cargando carrito...</p>
    </div>
</section>

<script>
function cargarCarrito() {
    $.getJSON('/backend/api/carrito/obtener.php')
        .done(function(data) {
            var html = '';
            if (data.carrito.length === 0) {
                html = '<div class="carrito-vacio">';
                html += '<p>Tu carrito está vacío.</p>';
                html += '<a href="/frontend/catalogo.php" class="btn btn-primary">Ir al catálogo</a>';
                html += '</div>';
            } else {
                html += '<table class="carrito-tabla"><thead><tr>';
                html += '<th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th>';
                html += '</tr></thead><tbody>';
                data.carrito.forEach(function(item) {
                    var subtotal = (item.precio * item.cantidad).toFixed(2);
                    html += '<tr>';
                    html += '<td>' + item.nombre + '</td>';
                    html += '<td>' + parseFloat(item.precio).toFixed(2) + ' &euro;</td>';
                    html += '<td><input type="number" value="' + item.cantidad + '" min="1" class="cantidad-input" data-id="' + item.id_producto + '"></td>';
                    html += '<td>' + subtotal + ' &euro;</td>';
                    html += '<td><button class="btn-eliminar" data-id="' + item.id_producto + '">&times;</button></td>';
                    html += '</tr>';
                });
                html += '</tbody></table>';
                html += '<div class="carrito-total">';
                html += '<h3>Total: ' + data.total + ' &euro;</h3>';
                html += '<button id="btnRealizarPedido" class="btn btn-primary">Realizar Pedido</button>';
                html += '</div>';
            }
            $('#carritoContenido').html(html);
        })
        .fail(function() {
            $('#carritoContenido').html('<p>Error al cargar el carrito.</p>');
        });
}

$(document).ready(function() {
    cargarCarrito();

    $(document).on('change', '.cantidad-input', function() {
        var id = $(this).data('id');
        var cantidad = $(this).val();
        $.ajax({
            url: '/backend/api/carrito/actualizar.php',
            method: 'PUT',
            data: JSON.stringify({ producto_id: id, cantidad: parseInt(cantidad) }),
            contentType: 'application/json',
            success: function() { cargarCarrito(); }
        });
    });

    $(document).on('click', '.btn-eliminar', function() {
        var id = $(this).data('id');
        $.ajax({
            url: '/backend/api/carrito/eliminar.php',
            method: 'DELETE',
            data: JSON.stringify({ producto_id: id }),
            contentType: 'application/json',
            success: function() { cargarCarrito(); }
        });
    });

    $(document).on('click', '#btnRealizarPedido', function() {
        $.post('/backend/api/pedidos/crear.php')
            .done(function(resp) {
                alert('Pedido realizado con éxito. Nº de pedido: ' + resp.pedido_id);
                cargarCarrito();
            })
            .fail(function(xhr) {
                var err = xhr.responseJSON || { error: 'Error al realizar pedido' };
                if (xhr.status === 401) {
                    alert('Debes iniciar sesión para realizar un pedido.');
                    window.location.href = '/frontend/login.php';
                } else {
                    alert(err.error);
                }
            });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
