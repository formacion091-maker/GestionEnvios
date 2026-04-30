<?php include("conexion.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Envíos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">📦 Gestión de Envíos</h2>

    <a href="crear.php" class="btn btn-primary mb-3">+ Nuevo Envío</a>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Descripción</th>
                <th>Destino</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM envios");

        while($row = $result->fetch_assoc()) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['codigo']; ?></td>
            <td><?php echo $row['descripcion']; ?></td>
            <td><?php echo $row['destino']; ?></td>
            <td><?php echo $row['telefono']; ?></td>
            <td>
                <a href="editar.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="eliminar.php?id=<?php echo $row['id']; ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar este envío?')">
                   Eliminar
                </a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>