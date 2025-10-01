<?php
include 'db.php';

$sql = "SELECT * FROM personas";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Personas</title>
    <style>
        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        a {
            padding: 5px 10px;
            background-color: #2196f3;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a:hover {
            background-color: #1976d2;
        }
        .actions a {
            margin: 0 5px;
        }
        .btn-nuevo {
            display: block;
            width: 150px;
            margin: 20px auto;
            text-align: center;
            background-color: #4caf50;
        }
    </style>
</head>
<body>

    <h2 style="text-align:center;">Lista de Personas</h2>

    <a class="btn-nuevo" href="insertar.php">➕ Nueva Persona</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nombre']) ?></td>
                    <td><?= htmlspecialchars($row['correo']) ?></td>
                    <td class="actions">
                        <a href="actualizar.php?id=<?= $row['id'] ?>">✏️ Editar</a>
                        <a href="eliminar.php?id=<?= $row['id'] ?>" onclick="return confirm('¿Eliminar esta persona?')">🗑️ Eliminar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">No hay registros</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <p style="text-align:center;"><a href="index.php">← Volver al Inicio</a></p>

</body>
</html>
