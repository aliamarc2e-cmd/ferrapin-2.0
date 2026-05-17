<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<section class="hero">
    <div class="hero-content">
        <h1>Bienvenido a Ferrapin 2.0</h1>
        <p>Tu ferretería online de confianza. Encuentra todo lo que necesitas para tus proyectos.</p>
        <a href="/frontend/catalogo.php" class="btn btn-primary">Ver Catálogo</a>
    </div>
</section>

<section class="features">
    <h2>¿Por qué elegirnos?</h2>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">&#128666;</div>
            <h3>Envío Rápido</h3>
            <p>Recibe tus productos en 24-48 horas.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">&#128274;</div>
            <h3>Pago Seguro</h3>
            <p>Transacciones protegidas y cifradas.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">&#128230;</div>
            <h3>Gran Catálogo</h3>
            <p>Miles de productos para tu hogar y obra.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">&#128222;</div>
            <h3>Atención al Cliente</h3>
            <p>Soporte personalizado para ayudarte.</p>
        </div>
    </div>
</section>

<section class="productos-destacados">
    <h2>Productos Destacados</h2>
    <div class="productos-grid" id="productosDestacados">
        <p class="loading">Cargando productos...</p>
    </div>
</section>

<script>
$(document).ready(function() {
    $.getJSON('/backend/api/productos/listar.php?destacados=1')
        .done(function(data) {
            var html = '';
            data.forEach(function(p) {
                html += '<div class="producto-card">';
                html += '<img src="/frontend/assets/img/' + p.imagen + '" alt="' + p.nombre + '" onerror="this.src=\'/frontend/assets/img/default.png\'">';
                html += '<h3>' + p.nombre + '</h3>';
                html += '<p class="categoria">' + p.categoria + '</p>';
                html += '<p class="precio">' + parseFloat(p.precio).toFixed(2) + ' &euro;</p>';
                html += '<a href="/frontend/producto.php?id=' + p.id_producto + '" class="btn btn-secondary">Ver m&aacute;s</a>';
                html += '</div>';
            });
            $('#productosDestacados').html(html);
        })
        .fail(function() {
            $('#productosDestacados').html('<p>Error al cargar productos.</p>');
        });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
