<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Envíos</title>
</head>
<body>

<h2>Lista de Envíos</h2>
<a href="crear.php">➕ Nuevo Envío</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Destino</th>
        <th>Descripción</th>
        <th>Emisor</th>
        <th>Acciones</th>
    </tr>

<?php
$result = $conn->query("SELECT * FROM envios");

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['destino']}</td>
        <td>{$row['descripcion']}</td>
        <td>{$row['emisor']}</td>
        <td>
            <a href='editar.php?id={$row['id']}'>Editar</a> |
            <a href='eliminar.php?id={$row['id']}'>Eliminar</a>
        </td>
    </tr>";
}
?>

</table>

</body>
</html>
