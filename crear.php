<?php include("conexion.php");

if ($_POST) {
    $codigo = $_POST['codigo'];
    $descripcion = $_POST['descripcion'];
    $destino = $_POST['destino'];
    $telefono = $_POST['telefono'];

    $conn->query("INSERT INTO envios (codigo, descripcion, destino, telefono)
                  VALUES ('$codigo','$descripcion','$destino','$telefono')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Envío</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>➕ Crear Envío</h2>

    <form method="POST" class="bg-white p-4 rounded shadow">
        <div class="mb-3">
            <label>Código</label>
            <input type="text" name="codigo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <input type="text" name="descripcion" class="form-control">
        </div>

        <div class="mb-3">
            <label>Destino</label>
            <input type="text" name="destino" class="form-control">
        </div>

        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control">
        </div>

        <button class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>

</body>
</html>