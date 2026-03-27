<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM envios WHERE id=$id");
$data = $result->fetch_assoc();

if ($_POST) {
    $destino = $_POST['destino'];
    $descripcion = $_POST['descripcion'];
    $emisor = $_POST['emisor'];

    $sql = "UPDATE envios 
            SET destino='$destino', descripcion='$descripcion', emisor='$emisor'
            WHERE id=$id";

    $conn->query($sql);
    header("Location: index.php");
}
?>

<h2>Editar Envío</h2>

<form method="POST">
    Destino:<br>
    <input type="text" name="destino" value="<?= $data['destino'] ?>" required><br><br>

    Descripción:<br>
    <textarea name="descripcion" required><?= $data['descripcion'] ?></textarea><br><br>

    Emisor:<br>
    <input type="text" name="emisor" value="<?= $data['emisor'] ?>" required><br><br>

    <button type="submit">Actualizar</button>
</form>
