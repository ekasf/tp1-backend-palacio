<?php
require_once 'Mascota.php';
require_once 'Dueno.php';
require_once 'Veterinario.php';
$duenos = [
    new Dueno('Luisa', 'Fernandez', 'LuisFer@gmail.com', '343477634'),
    new Dueno('Carlos', 'Armando', 'Carlos-Arma@gmail.com', '343438766'),
    new Dueno('Anastasia', 'Hernandez', 'Ana_Hernan@gmail.com', '343226497'),
    new Dueno('Pablo', 'Garcia', 'PabloGarsa@gmail.com', '343775988')
];


$veterinarios = [
    new Veterinario(1,'Martina','Godoy','Marti-G@gmail.com','MP-1124'),
    new Veterinario(2,'Juan','Alejandro','JuanAle@gmail.com','MP-2057'),
    new Veterinario(3,'Silvina','Romero','Silvi@gmail.com','MP-2572'),
];
$mascotas = [
    new Mascota('Ciro','Perro',3, 1),
    new Mascota('Katy','Gato',6, 2),
    new Mascota('Momo','Tortuga',12, 3),
];
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Veterinaria</title>
        <style>
            body{font-family:system-ui,sans-serif;max-with:900px;margin:2rem auto;padding 0 1rem};
            h2{border-bottom:2px solid #2e7d32; padding-bottom:.3rem;margin-top.2rem};
            li{margin:.3rem 0};
            .ok{color:#2e7d32};
            .err{color:#c62828};
            </style>
</head>
<body>
    <h1>Veterinaria</h1>
    <h2>Dueños</h2>
    <ul>
        <?php foreach ($duenos as $d):?>
            <li><?= htmlspecialchars($d->describir())?></li>
            <?php endforeach;?>
</ul>
            <h2>Veterinarios</h2>
            <ul>
                <?php foreach($veterinarios as $v):?>
                    <li><?= htmlspecialchars($v->describir())?></li>
                    <?php endforeach;?>
            </ul>
            <h2>Mascotas</h2>
            <ul>
                <?php foreach ($mascotas as $m):?>
                    <?php $NombreDueno = 'Sin Dueño';
                    foreach ($duenos as $d){
                        if($d->getDueno_id() === $m->getDueno_id()){
                            $NombreDueno = $d->getNombre().''.$d->getApellido();
                            break;
                        }
                    }
                    ?>
                    <li>
                        <?= htmlspecialchars($m->describir())?>
                        -Dueño: <strong><?= htmlspecialchars($NombreDueno)?></strong>
                    </li>
                    <?php endforeach;?>
            </ul>
            <p>Veterinario:<strong><?= htmlspecialchars($veterinarios[0]->describir())?></strong></p>
            <ul>
                <?php
                $Especies = ['Perro','Gato','Ave','Conejo','Tortuga','Hamster','Exotico'];
                foreach ($Especies as $esp){
                    $costo = $veterinarios[0]->calcularCostoConsulta($esp);
                    echo "<li class='ok'>calcularCostoConsulta(\"{$esp}\") = " . number_format($costo, 0, ',', '.') . "</li>";
                }
                ?>
                <li class="err">
                    <?php
                    try{
                        $veterinarios[0]->calcularCostoConsulta('Dinosaurio');
                    }
                    catch (Exception $e){
                        echo 'calcularCostoConsulta("Dinosaurio")->Exception'. htmlspecialchars($e->getMessage());
                    }
                    ?>
                </li>
            </ul>
            <ul>
                <li class="err">
                    <?php
                    try{
                        (new Mascota('','Perro',3,1));
                    }
                    catch (Exception $e){
                        echo 'Nombre vacio' . htmlspecialchars($e->getMessage()); 
                    }
                    ?>
                </li>
                <li class="err">
                    <?php
                    try{
                        (new Mascota('Rex','Perro',45,1));
                    }
                    catch (Exception $e){
                        echo 'Edad 45' . htmlspecialchars($e->getMessage());
                    }
                    ?>
                </li>
                <li class="err">
                    <?php
                    try{
                        (new Mascota('Rex','Dinosaurio',3,1));
                    }
                    catch (Exception $e){
                        echo 'Especie inválida' . htmlspecialchars($e->getMessage()); 
                    }
                    ?>
                </li>
                <li class="err">
                    <?php
                    try{
                        (new Dueno('Jose','Paz','juanpaz@gmail.com','3434-4536'));
                    }
                    catch (Exception $e){
                        echo 'El Telefono no debe de tener simbolos' . htmlspecialchars($e->getMessage());
                    }
                    ?>
                </li>
                <li class="err">
                    <?php
                    try{
                        (new Dueno('Jose','Paz','juanpazgmail.com','34344536'));
                    }
                    catch (Exception $e){
                        echo 'Email no valido' . htmlspecialchars($e->getMessage());
                    }
                    ?>
                </li>
                </ul>
                <p><a href="formulario.php">Alta de Mascota</a></p>
</body>
</html>