<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Lista de Personas</title>
    <style>
        /* Reset básico */
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            margin: 0;
            padding: 20px;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        h2 {
            font-weight: 700;
            font-size: 2.4rem;
            margin-bottom: 1rem;
            color: #2c3e50;
            text-align: center;
        }
        a.btn-nuevo {
            display: inline-block;
            background-color: #27ae60;
            color: #fff;
            padding: 0.75rem 1.8rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            box-shadow: 0 6px 12px rgba(39, 174, 96, 0.3);
            transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.15s ease;
            margin-bottom: 1.8rem;
            user-select: none;
        }
        a.btn-nuevo:hover,
        a.btn-nuevo:focus {
            background-color: #1e8449;
            box-shadow: 0 8px 20px rgba(30, 132, 73, 0.5);
            transform: translateY(-2px);
            outline: none;
        }
        form.search-form {
            width: 100%;
            max-width: 720px;
            margin-bottom: 1.8rem;
            display: flex;
            justify-content: center;
            gap: 0.8rem;
        }
        form.search-form input[type="text"] {
            flex: 1;
            padding: 0.65rem 1rem;
            font-size: 1rem;
            border: 2px solid #d1d9e6;
            border-radius: 8px;
            transition: border-color 0.3s ease;
        }
        form.search-form input[type="text"]:focus {
            border-color: #2980b9;
            outline: none;
            box-shadow: 0 0 6px rgba(41, 128, 185, 0.4);
        }
        form.search-form input[type="submit"] {
            background-color: #2980b9;
            color: white;
            border: none;
            padding: 0.65rem 1.6rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 5px 12px rgba(41, 128, 185, 0.4);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            user-select: none;
        }
        form.search-form input[type="submit"]:hover,
        form.search-form input[type="submit"]:focus {
            background-color: #1c5980;
            box-shadow: 0 7px 18px rgba(28, 89, 128, 0.6);
            outline: none;
        }
        table {
            width: 100%;
            max-width: 720px;
            border-collapse: separate;
            border-spacing: 0 10px;
            background: transparent;
        }
        thead tr {
            background-color: #2980b9;
            color: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(41, 128, 185, 0.3);
        }
        thead th {
            padding: 14px 20px;
            font-weight: 700;
            text-align: center;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            user-select: none;
        }
        tbody tr {
            background-color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            border-radius: 12px;
            transition: box-shadow 0.3s ease;
        }
        tbody tr:hover {
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }
        tbody td {
            padding: 14px 20px;
            text-align: center;
            vertical-align: middle;
            font-size: 1rem;
            color: #34495e;
        }
        tbody td.actions {
            display: flex;
            justify-content: center;
            gap: 12px;
        }
        tbody td.actions a {
            background-color: #3498db;
            color: white;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.3);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            user-select: none;
        }
        tbody td.actions a:hover,
        tbody td.actions a:focus {
            background-color: #217dbb;
            box-shadow: 0 6px 18px rgba(33, 125, 187, 0.5);
            outline: none;
        }
        tbody td.actions a.delete {
            background-color: #e74c3c;
            box-shadow: 0 4px 10px rgba(231, 76, 60, 0.3);
        }
        tbody td.actions a.delete:hover,
        tbody td.actions a.delete:focus {
            background-color: #b03a2e;
            box-shadow: 0 6px 18px rgba(176, 58, 46, 0.5);
        }
        .pagination {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            user-select: none;
        }
        .pagination a {
            padding: 10px 16px;
            background-color: #2980b9;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 5px 12px rgba(41, 128, 185, 0.4);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        .pagination a:hover,
        .pagination a:focus {
            background-color: #1c5980;
            box-shadow: 0 7px 18px rgba(28, 89, 128, 0.6);
            outline: none;
        }
        .pagination a.active {
            background-color: #1c5980;
            box-shadow: 0 7px 18px rgba(28, 89, 128, 0.8);
            cursor: default;
            pointer-events: none;
        }
        p.back-link {
            margin-top: 30px;
            font-size: 1rem;
            color: #2980b9;
            user-select: none;
        }
        p.back-link a {
            color: #2980b9;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        p.back-link a:hover,
        p.back-link a:focus {
            color: #1c5980;
            outline: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            table, form.search-form, a.btn-nuevo {
                max-width: 100%;
            }
            tbody td.actions {
                flex-direction: column;
                gap: 8px;
            }
            tbody td.actions a {
                padding: 8px 0;
                font-size: 1rem;
            }
        }
        @media (max-width: 400px) {
            form.search-form {
                flex-direction: column;
                gap: 12px;
            }
            form.search-form input[type="text"],
            form.search-form input[type="submit"] {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <h2>Lista de Personas</h2>

    <a class="btn-nuevo" href="insertar.php" aria-label="Agregar nueva persona">➕ Nueva Persona</a>

    <form method="get" class="search-form" role="search" aria-label="Formulario de búsqueda">
        <input type="text" name="search" placeholder="Buscar por nombre o correo" value="<?= htmlspecialchars($search ?? '') ?>" aria-label="Buscar por nombre o correo" />
        <input type="submit" value="Buscar" aria-label="Botón buscar" />
    </form>

    <table role="table" aria-label="Tabla de personas">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Correo</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($result) && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nombre']) ?></td>
                    <td><?= htmlspecialchars($row['correo']) ?></td>
                    <td class="actions">
                        <a href="actualizar.php?id=<?= (int)$row['id'] ?>" aria-label="Editar persona <?= htmlspecialchars($row['nombre']) ?>">✏️ Editar</a>
                        <a href="eliminar.php?id=<?= (int)$row['id'] ?>" class="delete" onclick="return confirm(&quot;¿Eliminar esta persona?&quot;)" aria-label="Eliminar persona <?= htmlspecialchars($row['nombre']) ?>">🗑️ Eliminar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4" style="padding: 20px; font-style: italic; color: #7f8c8d;">No hay registros</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <?php if (!empty($totalPages) && $totalPages > 1): ?>
        <nav class="pagination" aria-label="Paginación de resultados">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($search ?? '') ?>" class="<?= ($i === ($page ?? 1)) ? 'active' : '' ?>" aria-current="<?= ($i === ($page ?? 1)) ? 'page' : 'false' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>

    <p class="back-link"><a href="index.php" aria-label="Volver al inicio">← Volver al Inicio</a></p>

</body>
</html>
