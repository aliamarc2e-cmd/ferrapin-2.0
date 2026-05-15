<?php
$titulo = 'Mis Pedidos';
require_once __DIR__ . '/../../backend/config/database.php';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['usuario_id'])) { header('Location: ../auth/login.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha DESC");
$stmt->execute([$_SESSION['usuario_id']]);
$pedidos = $stmt->fetchAll();
?>

<h2>Mis Pedidos</h2>
<?php if (empty($pedidos)): ?>
    <p class="no-results">No has realizado ningun pedido todavia.</p>
    <a href="../pages/catalog.php" class="btn btn-submit">Ver Catalogo</a>
<?php else: ?>
    <div class="orders-list">
        <?php foreach ($pedidos as $pedido): ?>
            <div class="order-card">
                <div class="order-header">
                    <span class="order-id">Pedido #<?php echo str_pad($pedido['id_pedido'], 6, '0', STR_PAD_LEFT); ?></span>
                    <span class="order-date"><?php echo date('d/m/Y H:i', strtotime($pedido['fecha'])); ?></span>
                    <span class="order-total"><?php echo number_format($pedido['total'], 2); ?> EUR</span>
                    <span class="status-<?php echo $pedido['estado']; ?>"><?php echo ucfirst($pedido['estado']); ?></span>
                </div>
                <div class="order-body">
                    <?php
                    $stmtDet = $pdo->prepare("SELECT dp.*, p.nombre FROM detalle_pedido dp JOIN productos p ON dp.producto_id = p.id_producto WHERE dp.pedido_id = ?");
                    $stmtDet->execute([$pedido['id_pedido']]);
                    $detalles = $stmtDet->fetchAll();
                    ?>
                    <ul class="order-items">
                        <?php foreach ($detalles as $d): ?>
                            <li><?php echo htmlspecialchars($d['nombre']); ?> x<?php echo $d['cantidad']; ?> - <?php echo number_format($d['precio'] * $d['cantidad'], 2); ?> EUR</li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
