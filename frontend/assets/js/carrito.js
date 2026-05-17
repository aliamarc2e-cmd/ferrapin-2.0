$(document).ready(function() {
    $(document).on('change', '.cantidad-input', function() {
        var id = $(this).data('id');
        var cantidad = parseInt($(this).val());
        if (cantidad < 1) cantidad = 1;
        $.ajax({
            url: '/backend/api/carrito/actualizar.php',
            method: 'PUT',
            data: JSON.stringify({ producto_id: id, cantidad: cantidad }),
            contentType: 'application/json',
            success: function(resp) {
                if (typeof actualizarCarrito === 'function') {
                    actualizarCarrito();
                }
            }
        });
    });

    $(document).on('click', '.btn-eliminar', function() {
        var id = $(this).data('id');
        $.ajax({
            url: '/backend/api/carrito/eliminar.php',
            method: 'DELETE',
            data: JSON.stringify({ producto_id: id }),
            contentType: 'application/json',
            success: function() {
                location.reload();
            }
        });
    });
});
