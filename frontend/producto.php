<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<section class="producto-detalle" id="productoDetalle">
    <p class="loading">Cargando producto...</p>
</section>

<script>
$(document).ready(function() {
    var params = new URLSearchParams(window.location.search);
    var id = params.get('id');

    if (!id) {
        $('#productoDetalle').html('<p>Producto no encontrado.</p>');
        return;
    }

    $.getJSON('/backend/api/productos/detalle.php?id=' + id)
        .done(function(p) {
            var html = '<div class="producto-detalle-grid">';
            html += '<div class="producto-imagen">';
            html += '<img src="/frontend/assets/img/' + p.imagen + '" alt="' + p.nombre + '" onerror="this.src=\'/frontend/assets/img/default.png\'">';
            html += '</div>';
            html += '<div class="producto-info">';
            html += '<h2>' + p.nombre + '</h2>';
            html += '<p class="categoria">' + p.categoria + '</p>';
            html += '<p class="precio-lg">' + parseFloat(p.precio).toFixed(2) + ' &euro;</p>';
            html += '<p class="descripcion">' + (p.descripcion || 'Sin descripción disponible.') + '</p>';
            html += '<p class="stock ' + (p.stock > 0 ? 'en-stock' : 'sin-stock') + '">' + (p.stock > 0 ? 'En stock (' + p.stock + ' unidades)' : 'Sin stock') + '</p>';

            if (p.stock > 0) {
                html += '<div class="add-carrito">';
                html += '<label for="cantidad">Cantidad:</label>';
                html += '<input type="number" id="cantidad" value="1" min="1" max="' + p.stock + '">';
                html += '<button class="btn btn-primary" onclick="agregarAlCarrito(' + p.id_producto + ')">Añadir al Carrito</button>';
                html += '</div>';
            }

            html += '<a href="/frontend/catalogo.php" class="btn btn-secondary">&larr; Volver al catálogo</a>';
            html += '</div></div>';
            $('#productoDetalle').html(html);
        })
        .fail(function() {
            $('#productoDetalle').html('<p>Error al cargar el producto.</p>');
        });
});

function agregarAlCarrito(producto_id) {
    var cantidad = $('#cantidad').val() || 1;
    $.post('/backend/api/carrito/agregar.php', { producto_id: producto_id, cantidad: cantidad })
        .done(function(resp) {
            alert(resp.mensaje);
        })
        .fail(function(xhr) {
            var err = xhr.responseJSON || { error: 'Error al añadir' };
            alert(err.error);
        });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
