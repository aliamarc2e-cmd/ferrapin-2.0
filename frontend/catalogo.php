<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<section class="catalogo">
    <h2>Catálogo de Productos</h2>
    <div class="catalogo-controls">
        <div class="search-box">
            <input type="text" id="buscarInput" placeholder="Buscar productos...">
            <button id="btnBuscar" class="btn btn-secondary">Buscar</button>
        </div>
        <div class="filter-box">
            <label for="filtroCategoria">Filtrar por categoría:</label>
            <select id="filtroCategoria">
                <option value="">Todas las categorías</option>
            </select>
        </div>
    </div>
    <div class="productos-grid" id="productosList">
        <p class="loading">Cargando productos...</p>
    </div>
</section>

<script>
function cargarProductos(url) {
    $.getJSON(url)
        .done(function(data) {
            var html = '';
            if (data.length === 0) {
                html = '<p class="no-resultados">No se encontraron productos.</p>';
            } else {
                data.forEach(function(p) {
                    html += '<div class="producto-card">';
                    html += '<img src="/frontend/assets/img/' + p.imagen + '" alt="' + p.nombre + '" onerror="this.src=\'/frontend/assets/img/default.png\'">';
                    html += '<h3>' + p.nombre + '</h3>';
                    html += '<p class="categoria">' + p.categoria + '</p>';
                    html += '<p class="precio">' + parseFloat(p.precio).toFixed(2) + ' &euro;</p>';
                    html += '<p class="stock">Stock: ' + p.stock + '</p>';
                    html += '<a href="/frontend/producto.php?id=' + p.id_producto + '" class="btn btn-secondary">Ver detalle</a>';
                    html += '</div>';
                });
            }
            $('#productosList').html(html);
        })
        .fail(function() {
            $('#productosList').html('<p>Error al cargar productos.</p>');
        });
}

$(document).ready(function() {
    $.getJSON('/backend/api/categorias/listar.php')
        .done(function(categorias) {
            var options = '<option value="">Todas las categorías</option>';
            categorias.forEach(function(c) {
                options += '<option value="' + c.id_categoria + '">' + c.nombre + '</option>';
            });
            $('#filtroCategoria').html(options);
        });

    cargarProductos('/backend/api/productos/listar.php');

    $('#btnBuscar').click(function() {
        var q = $('#buscarInput').val().trim();
        if (q) {
            cargarProductos('/backend/api/productos/buscar.php?q=' + encodeURIComponent(q));
        } else {
            cargarProductos('/backend/api/productos/listar.php');
        }
    });

    $('#buscarInput').keypress(function(e) {
        if (e.which === 13) $('#btnBuscar').click();
    });

    $('#filtroCategoria').change(function() {
        var cat = $(this).val();
        if (cat) {
            cargarProductos('/backend/api/productos/filtrar.php?categoria_id=' + cat);
        } else {
            cargarProductos('/backend/api/productos/listar.php');
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
