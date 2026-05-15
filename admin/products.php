<?php
$titulo = 'Gestionar Productos';
require_once '../config/database.php';
require_once '../includes/header.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $precio = (float)$_POST['precio'];
        $stock = (int)$_POST['stock'];
        $categoria_id = (int)$_POST['categoria_id'];

        if ($action === 'add') {
            $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $descripcion, $precio, $stock, $categoria_id]);
            $mensaje = 'Producto añadido correctamente.';
        } else {
            $id = (int)$_POST['id'];
            $stmt = $pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, categoria_id=? WHERE id_producto=?");
            $stmt->execute([$nombre, $descripcion, $precio, $stock, $categoria_id, $id]);
            $mensaje = 'Producto actualizado correctamente.';
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM productos WHERE id_producto = ?");
        $stmt->execute([$id]);
        $mensaje = 'Producto eliminado correctamente.';
    }
}

$stmt = $pdo->query("SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id_categoria ORDER BY p.nombre ASC");
$productos = $stmt->fetchAll();

$stmtCat = $pdo->query("SELECT * FROM categorias");
$categorias = $stmtCat->fetchAll();
?>

<h2>Gestionar Productos</h2>
<?php if ($mensaje): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($mensaje); ?></div>
<?php endif; ?>

<button class="btn btn-submit" onclick="document.getElementById('form-producto').classList.toggle('hidden')">Nuevo Producto</button>

<form method="POST" id="form-producto" class="admin-form hidden" enctype="multipart/form-data">
    <input type="hidden" name="action" value="add">
    <h3>Añadir Producto</h3>
    <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="nombre" required>
    </div>
    <div class="form-group">
        <label>Descripción</label>
        <textarea name="descripcion" rows="3"></textarea>
    </div>
    <div class="form-group">
        <label>Precio (€)</label>
        <input type="number" name="precio" step="0.01" required>
    </div>
    <div class="form-group">
        <label>Stock</label>
        <input type="number" name="stock" required>
    </div>
    <div class="form-group">
        <label>Categoría</label>
        <select name="categoria_id" required>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?php echo $cat['id_categoria']; ?>"><?php echo htmlspecialchars($cat['nombre']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-submit">Guardar</button>
</form>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?php echo $p['id_producto']; ?></td>
                <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                <td><?php echo htmlspecialchars($p['categoria']); ?></td>
                <td><?php echo number_format($p['precio'], 2); ?> €</td>
                <td><?php echo $p['stock']; ?></td>
                <td class="actions">
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $p['id_producto']; ?>">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
