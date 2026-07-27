<?php include '../templates/header.php'; ?>

<h2>Solicita un Pase Gratis de 1 Día</h2>
<form action="" method="POST" class="contact-form">
    <label for="nombre">Nombre Completo:</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="email">Correo Electrónico:</label>
    <input type="email" id="email" name="email" required>

    <label for="mensaje">¿Qué objetivo quieres lograr?</label>
    <textarea id="mensaje" name="mensaje" rows="4" required></textarea>

    <button type="submit">Obtener Pase VIP</button>
</form>

<?php include '../templates/footer.php'; ?>