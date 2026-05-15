$(document).ready(function() {

    $('.add-to-cart').on('click', function() {
        var productoId = $(this).data('id');
        var cantidad = $('#cantidad').val() || 1;

        $.ajax({
            url: '../api/cart.php',
            method: 'POST',
            data: {
                action: 'add',
                producto_id: productoId,
                cantidad: cantidad
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                } else {
                    if (response.message.indexOf('sesión') > -1) {
                        window.location.href = '../auth/login.php';
                    } else {
                        alert('Error: ' + response.message);
                    }
                }
            },
            error: function() {
                alert('Error de conexión. Inténtalo de nuevo.');
            }
        });
    });

    function loadCart() {
        $.ajax({
            url: '../api/cart.php',
            method: 'POST',
            data: { action: 'get' },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    var html = '';
                    if (response.items.length === 0) {
                        html = '<p class="no-results">Tu carrito está vacío.</p>';
                        $('#checkout-btn').hide();
                    } else {
                        html += '<table class="cart-table">';
                        html += '<thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr></thead><tbody>';
                        $.each(response.items, function(i, item) {
                            var subtotal = (item.precio * item.cantidad).toFixed(2);
                            html += '<tr>';
                            html += '<td>' + item.nombre + '</td>';
                            html += '<td>' + item.precio + ' €</td>';
                            html += '<td><input type="number" class="cart-qty" value="' + item.cantidad + '" min="1" data-id="' + item.id + '"></td>';
                            html += '<td>' + subtotal + ' €</td>';
                            html += '<td><button class="cart-remove" data-id="' + item.id + '">Eliminar</button></td>';
                            html += '</tr>';
                        });
                        html += '</tbody>';
                        html += '<tfoot><tr><td colspan="3"><strong>Total</strong></td><td colspan="2"><strong>' + response.total + ' €</strong></td></tr></tfoot>';
                        html += '</table>';
                        $('#checkout-btn').show();
                    }
                    $('#cart-content').html(html);
                }
            }
        });
    }

    if (window.location.href.indexOf('cart.php') > -1) {
        loadCart();
    }

    $(document).on('change', '.cart-qty', function() {
        var productoId = $(this).data('id');
        var cantidad = $(this).val();
        var self = this;

        $.ajax({
            url: '../api/cart.php',
            method: 'POST',
            data: { action: 'update', producto_id: productoId, cantidad: cantidad },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    loadCart();
                }
            }
        });
    });

    $(document).on('click', '.cart-remove', function() {
        var productoId = $(this).data('id');
        var self = this;

        $.ajax({
            url: '../api/cart.php',
            method: 'POST',
            data: { action: 'remove', producto_id: productoId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    loadCart();
                }
            }
        });
    });

    $('#register-form').on('submit', function(e) {
        var password = $('#password').val();
        var confirmar = $('#confirmar_password').val();
        if (password.length < 6) {
            alert('La contraseña debe tener al menos 6 caracteres.');
            e.preventDefault();
            return false;
        }
        if (password !== confirmar) {
            alert('Las contraseñas no coinciden.');
            e.preventDefault();
            return false;
        }
    });
});
