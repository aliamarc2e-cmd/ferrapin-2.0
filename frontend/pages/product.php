<?php
$titulo = 'Detalle del Producto';
require_once __DIR__ . '/../../backend/config/database.php';
require_once __DIR__ . '/../includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id_categoria WHERE p.id_producto = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto):
    header('Location: catalog.php');
    exit;
endif;
?>

<div class="product-detail">
    <div class="product-detail-image">
        <img src="../../uploads/<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
    </div>
    <div class="product-detail-info">
        <h2><?php echo htmlspecialchars($producto['nombre']); ?></h2>
        <p class="product-category"><?php echo htmlspecialchars($producto['categoria']); ?></p>
        <p class="product-price-large"><?php echo number_format($producto['precio'], 2); ?> EUR</p>
        <p class="product-description"><?php echo nl2br(htmlspecialchars($producto['descripcion'])); ?></p>
        <p class="product-stock <?php echo $producto['stock'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
            <?php echo $producto['stock'] > 0 ? "En stock (" . $producto['stock'] . " uds.)" : "Agotado"; ?>
        </p>
        <div class="product-detail-actions">
            <label for="cantidad">Cantidad:</label>
            <input type="number" id="cantidad" value="1" min="1" max="<?php echo $producto['stock']; ?>">
            <button class="btn btn-cart add-to-cart" data-id="<?php echo $producto['id_producto']; ?>">Anadir al Carrito</button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
