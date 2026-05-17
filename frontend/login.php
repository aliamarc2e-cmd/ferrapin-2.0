<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<section class="form-section">
    <div class="form-container">
        <h2>Iniciar Sesión</h2>
        <p>Accede a tu cuenta de Ferrapin 2.0</p>
        <form id="formLogin" novalidate>
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" required placeholder="correo@ejemplo.com">
                <span class="error-message"></span>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required placeholder="Tu contraseña">
                <span class="error-message"></span>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Iniciar Sesión</button>
        </form>
        <p class="form-footer">¿No tienes cuenta? <a href="/frontend/registro.php">Regístrate aquí</a></p>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
