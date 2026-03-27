<?php include 'db.php'; ?>

<?php
if ($_POST) {
    $destino = $_POST['destino'];
    $descripcion = $_POST['descripcion'];
    $emisor = $_POST['emisor'];

    $sql = "INSERT INTO envios (destino, descripcion, emisor)
            VALUES ('$destino', '$descripcion', '$emisor')";

    $conn->query($sql);
    header("Location: index.php");
}
?>

<h2>Nuevo Envío</h2>

<form method="POST">
    Destino:<br>
    <input type="text" name="destino" required><br><br>

    Descripción:<br>
    <textarea name="descripcion" required></textarea><br><br>

    Emisor:<br>
    <input type="text" name="emisor" required><br><br>

    <button type="submit">Guardar</button>
</form>
