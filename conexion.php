<?php
$conexion = new
PDO("mysql:host=localhost;dbname=bd","root","");
?><?php
require 'conexion.php';

$sql = "SELECT * FROM clientes";
$stmt = $conexion->query($sql);
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Lista de Clientes</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombres</th>
        <th>Apellidos</th>
        <th>Dirección</th>
        <th>Teléfono</th>
    </tr>

    <?php foreach ($clientes as $c): ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= $c['nombres'] ?></td>
        <td><?= $c['apellidos'] ?></td>
        <td><?= $c['direccion'] ?></td>
        <td><?= $c['telefono'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>