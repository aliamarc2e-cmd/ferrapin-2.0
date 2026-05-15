<?php
$titulo = 'Inicio';
require_once 'config/database.php';
require_once 'includes/header.php';

$stmt = $pdo->query("SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id_categoria ORDER BY p.created_at DESC LIMIT 6");
$destacados = $stmt->fetchAll();

$stmtCat = $pdo->query("SELECT * FROM categorias");
$categorias = $stmtCat->fetchAll();
?>

<section class="hero">
    <div class="hero-content">
        <h2>Tu ferretería de confianza, ahora online</h2>
        <p>Encuentra todo lo que necesitas para tus proyectos de bricolaje, construcción y reformas.</p>
        <a href="products/catalog.php" class="btn-hero">Ver Catálogo</a>
    </div>
</section>

<section class="categories-section">
    <h2>Categorías</h2>
    <div class="categories-grid">
        <?php foreach ($categorias as $cat): ?>
            <a href="products/catalog.php?categoria=<?php echo $cat['id_categoria']; ?>" class="category-card">
                <?php echo htmlspecialchars($cat['nombre']); ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="featured-section">
    <h2>Productos Destacados</h2>
    <div class="products-grid">
        <?php foreach ($destacados as $producto): ?>
            <div class="product-card">
                <img src="uploads/<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="product-img">
                <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                <p class="product-category"><?php echo htmlspecialchars($producto['categoria']); ?></p>
                <p class="product-price"><?php echo number_format($producto['precio'], 2); ?> €</p>
                <a href="products/product.php?id=<?php echo $producto['id_producto']; ?>" class="btn btn-detail">Ver Producto</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
