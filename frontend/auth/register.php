<?php
$titulo = 'Registro';
require_once __DIR__ . '/../../backend/config/database.php';
require_once __DIR__ . '/../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar_password'] ?? '';

    if (empty($nombre) || empty($email) || empty($password) || empty($confirmar)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El formato del email no es valido.';
    } elseif (strlen($password) < 6) {
        $error = 'La contrasena debe tener al menos 6 caracteres.';
    } elseif ($password !== $confirmar) {
        $error = 'Las contrasenas no coinciden.';
    } else {
        $stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Este email ya esta registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, 'cliente')");
            $stmt->execute([$nombre, $email, $hash]);
            $success = 'Cuenta creada correctamente. <a href="login.php">Inicia sesion</a>';
        }
    }
}
?>

<h2>Crear Cuenta</h2>
<form method="POST" class="auth-form" id="register-form">
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php elseif ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <div class="form-group">
        <label for="nombre">Nombre completo</label>
        <input type="text" name="nombre" id="nombre" required minlength="2">
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>
    </div>
    <div class="form-group">
        <label for="password">Contrasena (minimo 6 caracteres)</label>
        <input type="password" name="password" id="password" required minlength="6">
    </div>
    <div class="form-group">
        <label for="confirmar_password">Confirmar contrasena</label>
        <input type="password" name="confirmar_password" id="confirmar_password" required minlength="6">
    </div>
    <button type="submit" class="btn btn-submit">Crear Cuenta</button>
    <p class="form-footer">Ya tienes cuenta? <a href="login.php">Inicia sesion</a></p>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
