
<?php
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>

<nav class="main-nav">
    <ul>
        <li>
            <a href="/index.php" class="<?php echo ($pagina_actual == 'index.php') ? 'active' : ''; ?>">
                Inicio
            </a>
        </li>
        <li>
            <a href="/pages/nosotros.php" class="<?php echo ($pagina_actual == 'nosotros.php') ? 'active' : ''; ?>">
                Nosotros
            </a>
        </li>
        <li>
            <a href="servicios.php" class="<?php echo ($pagina_actual == 'servicios.php') ? 'active' : ''; ?>">
                Servicios
            </a>
        </li>
        <li>
            <a href="/pages/productos.php" class="<?php echo ($pagina_actual == 'productos.php') ? 'active' : ''; ?>">
                Productos
            </a>
        </li>
        <li>
            <a href="/pages/contacto.php" class="<?php echo ($pagina_actual == 'contacto.php') ? 'active' : ''; ?>">
                Contacto
            </a>
        </li>
    </ul>
</nav>