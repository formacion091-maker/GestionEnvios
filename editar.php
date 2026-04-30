<?php
include("conexion.php");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM envios WHERE id=$id");
$row = $result->fetch_assoc();

if ($_POST) {
    $codigo = $_POST['codigo'];
    $descripcion = $_POST['descripcion'];
    $destino = $_POST['destino'];
    $telefono = $_POST['telefono'];

    $conn->query("UPDATE envios SET
        codigo='$codigo',
        descripcion='$descripcion',
        destino='$destino',
        telefono='$telefono'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Envío</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>✏️ Editar Envío</h2>

    <form method="POST" class="bg-white p-4 rounded shadow">
        <div class="mb-3">
            <label>Código</label>
            <input type="text" name="codigo" value="<?php echo $row['codigo']; ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <input type="text" name="descripcion" value="<?php echo $row['descripcion']; ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Destino</label>
            <input type="text" name="destino" value="<?php echo $row['destino']; ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" value="<?php echo $row['telefono']; ?>" class="form-control">
        </div>

        <button class="btn btn-warning">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>

</body>
</html>