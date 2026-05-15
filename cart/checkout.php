<?php
$titulo = 'Confirmar Pedido';
require_once '../config/database.php';
require_once '../includes/header.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$carrito = $_SESSION['carrito'] ?? [];
if (empty($carrito)) {
    header('Location: cart.php');
    exit;
}

$total = 0;
foreach ($carrito as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, total, estado) VALUES (?, ?, 'confirmado')");
        $stmt->execute([$_SESSION['usuario_id'], $total]);
        $pedido_id = $pdo->lastInsertId();

        $stmtDetalle = $pdo->prepare("INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio) VALUES (?, ?, ?, ?)");
        $stmtStock = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");

        foreach ($carrito as $item) {
            $stmtDetalle->execute([$pedido_id, $item['id'], $item['cantidad'], $item['precio']]);
            $stmtStock->execute([$item['cantidad'], $item['id']]);
        }

        $pdo->commit();
        unset($_SESSION['carrito']);

        header('Location: order_confirmation.php?id=' . $pedido_id);
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = 'Error al procesar el pedido: ' . $e->getMessage();
    }
}
?>

<h2>Confirmar Pedido</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="order-summary">
    <h3>Resumen del pedido</h3>
    <table class="order-table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($carrito as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                    <td><?php echo number_format($item['precio'], 2); ?> €</td>
                    <td><?php echo $item['cantidad']; ?></td>
                    <td><?php echo number_format($item['precio'] * $item['cantidad'], 2); ?> €</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong><?php echo number_format($total, 2); ?> €</strong></td>
            </tr>
        </tfoot>
    </table>

    <form method="POST" class="checkout-form">
        <button type="submit" class="btn btn-submit">Confirmar y Realizar Pedido</button>
        <a href="cart.php" class="btn">Volver al Carrito</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
