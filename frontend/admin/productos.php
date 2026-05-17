<?php
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/middleware/auth.php';
verificarAdmin();
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<section class="admin">
    <h2>Gestión de Productos</h2>
    <button id="btnNuevoProducto" class="btn btn-primary">+ Nuevo Producto</button>
    <div id="formProductoContainer" style="display:none;">
        <form id="formProducto" class="admin-form">
            <input type="hidden" id="edit_id" name="id_producto">
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3"></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="precio">Precio (€)</label>
                    <input type="number" id="precio" name="precio" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock" required>
                </div>
                <div class="form-group">
                    <label for="categoria_id">Categoría</label>
                    <select id="categoria_id" name="categoria_id" required></select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
            <button type="button" id="btnCancelarProducto" class="btn btn-secondary">Cancelar</button>
        </form>
    </div>
    <table class="tabla" id="tablaProductos">
        <thead><tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Categoría</th><th>Acciones</th></tr></thead>
        <tbody></tbody>
    </table>
</section>

<script>
function cargarCategorias(selectId, selected) {
    $.getJSON('/backend/api/categorias/listar.php')
        .done(function(cats) {
            var html = '';
            cats.forEach(function(c) {
                html += '<option value="' + c.id_categoria + '"' + (selected == c.id_categoria ? ' selected' : '') + '>' + c.nombre + '</option>';
            });
            $('#' + selectId).html(html);
        });
}

function cargarProductos() {
    $.getJSON('/backend/api/admin/productos.php')
        .done(function(data) {
            var html = '';
            data.forEach(function(p) {
                html += '<tr>';
                html += '<td>' + p.id_producto + '</td>';
                html += '<td>' + p.nombre + '</td>';
                html += '<td>' + parseFloat(p.precio).toFixed(2) + ' €</td>';
                html += '<td>' + p.stock + '</td>';
                html += '<td>' + p.categoria + '</td>';
                html += '<td class="acciones">';
                html += '<button class="btn-editar" data-id="' + p.id_producto + '" data-nombre="' + p.nombre.replace(/"/g, '&quot;') + '" data-descripcion="' + (p.descripcion || '').replace(/"/g, '&quot;') + '" data-precio="' + p.precio + '" data-stock="' + p.stock + '" data-categoria="' + p.categoria_id + '">Editar</button> ';
                html += '<button class="btn-eliminar-prod" data-id="' + p.id_producto + '">Eliminar</button>';
                html += '</td></tr>';
            });
            $('#tablaProductos tbody').html(html);
        });
}

$(document).ready(function() {
    cargarCategorias('categoria_id');
    cargarProductos();

    $('#btnNuevoProducto').click(function() {
        $('#formProducto')[0].reset();
        $('#edit_id').val('');
        $('#formProductoContainer').slideDown();
    });

    $('#btnCancelarProducto').click(function() {
        $('#formProductoContainer').slideUp();
    });

    $('#formProducto').submit(function(e) {
        e.preventDefault();
        var id = $('#edit_id').val();
        var url = '/backend/api/admin/productos.php';
        var method = id ? 'PUT' : 'POST';
        var data = id ? {
            id_producto: parseInt(id),
            nombre: $('#nombre').val(),
            descripcion: $('#descripcion').val(),
            precio: $('#precio').val(),
            stock: $('#stock').val(),
            categoria_id: $('#categoria_id').val()
        } : {
            nombre: $('#nombre').val(),
            descripcion: $('#descripcion').val(),
            precio: $('#precio').val(),
            stock: $('#stock').val(),
            categoria_id: $('#categoria_id').val()
        };

        $.ajax({
            url: url,
            method: method,
            data: method === 'POST' ? data : JSON.stringify(data),
            contentType: method === 'POST' ? 'application/x-www-form-urlencoded' : 'application/json',
            success: function(resp) {
                alert(resp.mensaje);
                $('#formProductoContainer').slideUp();
                cargarProductos();
            },
            error: function(xhr) {
                var err = xhr.responseJSON || { error: 'Error' };
                alert(err.error);
            }
        });
    });

    $(document).on('click', '.btn-editar', function() {
        var btn = $(this);
        $('#edit_id').val(btn.data('id'));
        $('#nombre').val(btn.data('nombre'));
        $('#descripcion').val(btn.data('descripcion'));
        $('#precio').val(btn.data('precio'));
        $('#stock').val(btn.data('stock'));
        cargarCategorias('categoria_id', btn.data('categoria'));
        $('#formProductoContainer').slideDown();
    });

    $(document).on('click', '.btn-eliminar-prod', function() {
        if (!confirm('¿Eliminar este producto?')) return;
        var id = $(this).data('id');
        $.ajax({
            url: '/backend/api/admin/productos.php',
            method: 'DELETE',
            data: JSON.stringify({ id_producto: id }),
            contentType: 'application/json',
            success: function(resp) {
                alert(resp.mensaje);
                cargarProductos();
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
