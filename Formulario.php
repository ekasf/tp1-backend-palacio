<?php
require_once 'Mascota.php';
$errores = [];
$exito = false;
$mascotaCreada = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mascotaCreada = new Mascota($nombre, $especie, (int)$edad, $dueno_id);
    $nombre     = trim($_POST['nombre'] ?? '');
    $especie    = trim($_POST['especie'] ?? '');
    $edad       = trim($_POST['edad'] ?? '');
    $dueno_id   = (int) ($_POST['dueno_id'] ?? 0);

    if ($nombre === '') {
        $errores[] = 'El nombre de la mascota no puede estar vacio.';
    }
    if (!in_array($especie, ['Perro','Gato','Ave','Conejo','Tortuga','Hamster','Exotico'], true)) {
        $errores[] = 'La especie debe ser valida.';
    }
    if ($edad === '' || !ctype_digit($edad) || (int)$edad < 0 || (int)$edad > 30) {
        $errores[] = 'La edad debe ser un numero entero entre 0 y 30.';
    }
    if (empty($errores)) {
        try {
            $mascotaCreada = new Mascota($mascota_id, $nombre, $especie, (int)$edad, $dueno_id);
            $exito = true;
        } catch (Exception $e) {
            $errores[] = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de mascota</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 600px; margin: 2rem auto; padding: 0 1rem; }
        label { display: block; margin-top: .8rem; font-weight: 600; }
        input, select { width: 100%; padding: .4rem; box-sizing: border-box; }
        button { margin-top: 1rem; padding: .5rem 1.2rem; background: #2e7d32; color: #fff; border: 0; border-radius: 4px; cursor: pointer; }
        .err { color: #c62828; }
        .ok { color: #2e7d32; font-weight: 600; }
    </style>
</head>
<body>
    <h1>Alta de mascota</h1>

    <?php if ($exito): ?>
        <p class="ok">Mascota registrada: <?= htmlspecialchars($mascotaCreada->describir()) ?></p>
    <?php endif; ?>

    <?php if (!empty($errores)): ?>
        <ul class="err">
            <?php foreach ($errores as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="formulario.php">
               value="<?= htmlspecialchars($_POST['mascota_id'] ?? '') ?>">

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required
               value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">

        <label for="especie">Especie</label>
        <select id="especie" name="especie" required>
            <option value="">— Elegir —</option>
            <?php foreach (['Perro','Gato','Ave','Conejo','Tortuga','Hamster','Exotico'] as $esp): ?>
                <option value="<?= $esp ?>" <?= (($_POST['especie'] ?? '') === $esp) ? 'selected' : '' ?>>
                    <?= ucfirst($esp) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="edad">Edad (0 a 30)</label>
        <input type="number" id="edad" name="edad" min="0" max="30" required
               value="<?= htmlspecialchars($_POST['edad'] ?? '') ?>">

        <label for="dueno_id">ID del dueño</label>
        <input type="number" id="dueno_id" name="dueno_id" min="1" required
               value="<?= htmlspecialchars($_POST['dueno_id'] ?? '') ?>">

        <button type="submit">Registrar mascota</button>
    </form>

    <p><a href="index.php">Volver</a></p>
</body>
</html>