var API_BASE = '../backend/api/';

$(document).ready(function() {
    $('.add-to-cart').on('click', function() {
        var productoId = $(this).data('id');
        var cantidad = $('#cantidad').val() || 1;

        $.ajax({
            url: API_BASE + 'cart.php',
            method: 'POST',
            data: { action: 'add', producto_id: productoId, cantidad: cantidad },
            dataType: 'json',
            success: function(resp) {
                if (resp.success) { alert(resp.message); }
                else { window.location.href = '../frontend/auth/login.php'; }
            }
        });
    });

    if (window.location.href.indexOf('cart.php') > -1) { loadCart(); }

    function loadCart() {
        $.ajax({
            url: API_BASE + 'cart.php',
            method: 'POST',
            data: { action: 'get' },
            dataType: 'json',
            success: function(resp) {
                var html = '';
                if (!resp.success || resp.items.length === 0) {
                    html = '<p class="no-results">Tu carrito esta vacio.</p>';
                    $('#checkout-btn').hide();
                } else {
                    html += '<table class="cart-table"><thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr></thead><tbody>';
                    $.each(resp.items, function(i, item) {
                        var sub = (item.precio * item.cantidad).toFixed(2);
                        html += '<tr><td>' + item.nombre + '</td><td>' + item.precio + ' EUR</td>';
                        html += '<td><input type="number" class="cart-qty" value="' + item.cantidad + '" min="1" data-id="' + item.id + '"></td>';
                        html += '<td>' + sub + ' EUR</td>';
                        html += '<td><button class="cart-remove" data-id="' + item.id + '">Eliminar</button></td></tr>';
                    });
                    html += '</tbody><tfoot><tr><td colspan="3"><strong>Total</strong></td><td colspan="2"><strong>' + resp.total + ' EUR</strong></td></tr></tfoot></table>';
                    $('#checkout-btn').show();
                }
                $('#cart-content').html(html);
            }
        });
    }

    $(document).on('change', '.cart-qty', function() {
        var id = $(this).data('id'), cant = $(this).val();
        $.ajax({
            url: API_BASE + 'cart.php', method: 'POST',
            data: { action: 'update', producto_id: id, cantidad: cant },
            dataType: 'json',
            success: function(r) { if (r.success) loadCart(); }
        });
    });

    $(document).on('click', '.cart-remove', function() {
        var id = $(this).data('id');
        $.ajax({
            url: API_BASE + 'cart.php', method: 'POST',
            data: { action: 'remove', producto_id: id },
            dataType: 'json',
            success: function(r) { if (r.success) loadCart(); }
        });
    });

    $('#register-form').on('submit', function(e) {
        var p = $('#password').val(), c = $('#confirmar_password').val();
        if (p.length < 6) { alert('La contrasena debe tener al menos 6 caracteres.'); e.preventDefault(); return false; }
        if (p !== c) { alert('Las contrasenas no coinciden.'); e.preventDefault(); return false; }
    });
});
