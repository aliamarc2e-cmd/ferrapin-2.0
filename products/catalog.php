<?php
$titulo = 'Catálogo';
require_once '../config/database.php';
require_once '../includes/header.php';

$categoria_id = $_GET['categoria'] ?? '';
$busqueda = trim($_GET['busqueda'] ?? '');
$precio_min = $_GET['precio_min'] ?? '';
$precio_max = $_GET['precio_max'] ?? '';

$sql = "SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id_categoria WHERE 1=1";
$params = [];

if ($categoria_id !== '') {
    $sql .= " AND p.categoria_id = ?";
    $params[] = (int)$categoria_id;
}
if ($busqueda !== '') {
    $sql .= " AND (p.nombre LIKE ? OR p.descripcion LIKE ?)";
    $params[] = "%$busqueda%";
    $params[] = "%$busqueda%";
}
if ($precio_min !== '') {
    $sql .= " AND p.precio >= ?";
    $params[] = (float)$precio_min;
}
if ($precio_max !== '') {
    $sql .= " AND p.precio <= ?";
    $params[] = (float)$precio_max;
}

$sql .= " ORDER BY p.nombre ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();

$stmtCat = $pdo->query("SELECT * FROM categorias");
$categorias = $stmtCat->fetchAll();
?>

<h2>Catálogo de Productos</h2>

<form method="GET" class="filter-form">
    <input type="text" name="busqueda" placeholder="Buscar productos..." value="<?php echo htmlspecialchars($busqueda); ?>">
    <select name="categoria">
        <option value="">Todas las categorías</option>
        <?php foreach ($categorias as $cat): ?>
            <option value="<?php echo $cat['id_categoria']; ?>" <?php echo $categoria_id == $cat['id_categoria'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cat['nombre']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <input type="number" name="precio_min" placeholder="Precio mín." value="<?php echo htmlspecialchars($precio_min); ?>" step="0.01">
    <input type="number" name="precio_max" placeholder="Precio máx." value="<?php echo htmlspecialchars($precio_max); ?>" step="0.01">
    <button type="submit" class="btn btn-filter">Filtrar</button>
    <a href="catalog.php" class="btn btn-reset">Limpiar</a>
</form>

<?php if (count($productos) === 0): ?>
    <p class="no-results">No se encontraron productos con los filtros seleccionados.</p>
<?php else: ?>
    <div class="products-grid">
        <?php foreach ($productos as $producto): ?>
            <div class="product-card">
                <img src="../uploads/<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="product-img">
                <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                <p class="product-category"><?php echo htmlspecialchars($producto['categoria']); ?></p>
                <p class="product-price"><?php echo number_format($producto['precio'], 2); ?> €</p>
                <div class="product-actions">
                    <a href="product.php?id=<?php echo $producto['id_producto']; ?>" class="btn btn-detail">Ver</a>
                    <button class="btn btn-cart add-to-cart" data-id="<?php echo $producto['id_producto']; ?>">Añadir</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
