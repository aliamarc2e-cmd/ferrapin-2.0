<?php
$titulo = 'Pedido Confirmado';
require_once __DIR__ . '/../../backend/config/database.php';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['usuario_id'])) { header('Location: ../auth/login.php'); exit; }

$pedido_id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id_pedido = ? AND usuario_id = ?");
$stmt->execute([$pedido_id, $_SESSION['usuario_id']]);
$pedido = $stmt->fetch();
if (!$pedido) { header('Location: cart.php'); exit; }

$stmtDet = $pdo->prepare("SELECT dp.*, p.nombre FROM detalle_pedido dp JOIN productos p ON dp.producto_id = p.id_producto WHERE dp.pedido_id = ?");
$stmtDet->execute([$pedido_id]);
$detalles = $stmtDet->fetchAll();
?>

<div class="confirmation">
    <div class="confirmation-icon">OK</div>
    <h2>Pedido Confirmado!</h2>
    <p>Tu pedido se ha realizado correctamente.</p>
    <p class="confirmation-number">No de pedido: <strong>#<?php echo str_pad($pedido_id, 6, '0', STR_PAD_LEFT); ?></strong></p>
    <div class="order-details">
        <h3>Detalles del pedido</h3>
        <table class="order-table">
            <thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr></thead>
            <tbody>
                <?php foreach ($detalles as $d): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($d['nombre']); ?></td>
                        <td><?php echo number_format($d['precio'], 2); ?> EUR</td>
                        <td><?php echo $d['cantidad']; ?></td>
                        <td><?php echo number_format($d['precio'] * $d['cantidad'], 2); ?> EUR</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><td colspan="3"><strong>Total</strong></td><td><strong><?php echo number_format($pedido['total'], 2); ?> EUR</strong></td></tr>
            </tfoot>
        </table>
        <p class="order-status">Estado: <span class="status-<?php echo $pedido['estado']; ?>"><?php echo ucfirst($pedido['estado']); ?></span></p>
    </div>
    <a href="../pages/catalog.php" class="btn btn-submit">Seguir Comprando</a>
    <a href="history.php" class="btn">Mis Pedidos</a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
