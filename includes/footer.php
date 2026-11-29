<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <a class="footer-logo" href="index.php">Norte</a>
            <p>Tecnología seleccionada para el día a día. Pocas piezas, bien elegidas.</p>
            <p class="footer-badges">
                <span>Envío 24 h</span>
                <span>Recogida en tienda</span>
                <span>Seguimiento en tiempo real</span>
            </p>
        </div>

        <nav class="footer-col" aria-label="Explorar">
            <h2>Explorar</h2>
            <a href="index.php">Inicio</a>
            <a href="search.php">Catálogo</a>
            <a href="comments.php">Reseñas</a>
            <?php if (is_logged_in()): ?>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="admin.php">Panel</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="login.php">Cuenta</a>
            <?php endif; ?>
        </nav>

        <div class="footer-col">
            <h2>Contacto</h2>
            <a href="mailto:hola@norte.store">hola@norte.store</a>
            <span>Lun a Vie · 9:00–18:00</span>
            <span>Tienda central, Planta 2</span>
        </div>
    </div>

    <div class="footer-bottom">
        <span>© <?= date('Y') ?> Norte Commerce</span>
        <span class="footer-note">Tienda de demostración</span>
    </div>
</footer>
</body>
</html>