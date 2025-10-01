<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Insertar Persona</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

        /* Reset básico */
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen,
                Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            background-color: #f9fafb;
            margin: 0;
            padding: 40px 20px;
            color: #2e3a59;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        h2 {
            font-weight: 700;
            font-size: 2.8rem;
            margin-bottom: 2rem;
            color: #1f2937;
            text-align: center;
            letter-spacing: 0.04em;
        }
        form {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 32px 36px;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        label {
            font-weight: 600;
            font-size: 1.1rem;
            color: #334155;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 14px 16px;
            font-size: 1rem;
            border: 2px solid #cbd5e1;
            border-radius: 12px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            color: #1e293b;
            font-weight: 500;
        }
        input[type="text"]::placeholder,
        input[type="email"]::placeholder {
            color: #94a3b8;
        }
        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 10px rgba(37, 99, 235, 0.4);
            background-color: #fff;
        }
        input[type="submit"] {
            margin-top: 10px;
            padding: 14px 0;
            background-color: #2563eb;
            color: white;
            font-size: 1.15rem;
            font-weight: 700;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            box-shadow: 0 10px 28px rgba(37, 99, 235, 0.4);
            transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.15s ease;
            user-select: none;
        }
        input[type="submit"]:hover,
        input[type="submit"]:focus {
            background-color: #1e40af;
            box-shadow: 0 12px 36px rgba(30, 64, 175, 0.6);
            outline: none;
            transform: translateY(-2px);
        }
        .error {
            color: #dc2626;
            font-weight: 600;
            font-size: 1rem;
            text-align: center;
            margin-bottom: 1rem;
            user-select: none;
        }
        p.back-link {
            margin-top: 36px;
            font-size: 1.1rem;
            color: #2563eb;
            user-select: none;
            text-align: center;
        }
        p.back-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s ease;
        }
        p.back-link a:hover,
        p.back-link a:focus {
            color: #1e40af;
            outline: none;
        }

        /* Responsive */
        @media (max-width: 480px) {
            form {
                padding: 28px 24px;
            }
            h2 {
                font-size: 2.2rem;
            }
        }
    </style>
</head>
<body>

    <h2>Insertar Nueva Persona</h2>

    <?php
    // Asegúrate de definir la variable $error en PHP antes de este bloque.
    // Por ejemplo: $error = isset($error) ? $error : '';
    if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="insertar.php" novalidate>
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" placeholder="Ej. Juan Pérez" required autocomplete="name" />

        <label for="correo">Correo:</label>
        <input type="email" name="correo" id="correo" placeholder="ejemplo@correo.com" required autocomplete="email" />

        <input type="submit" value="Guardar">
    </form>

    <p class="back-link"><a href="index.php" aria-label="Volver al inicio">← Volver al Inicio</a></p>

</body>
</html>
