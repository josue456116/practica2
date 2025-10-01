<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>CRUD de Personas - Profesional Oscuro</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet" />
    <style>
        /* Reset */
        *, *::before, *::after {
            box-sizing: border-box;
        }
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            background-color: #121212;
            color: #e0e0e0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        header {
            background-color: #1f1f1f;
            padding: 2rem 1.5rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.7);
            border-bottom: 1px solid #333;
        }
        header h1 {
            margin: 0;
            font-weight: 600;
            font-size: 2.6rem;
            letter-spacing: 0.05em;
            color: #f5f5f5;
        }
        header p {
            margin-top: 0.5rem;
            font-weight: 400;
            font-size: 1.1rem;
            color: #bbb;
        }
        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 4rem 1rem;
            gap: 2.5rem;
            max-width: 680px;
            margin: 0 auto;
            flex-wrap: wrap;
        }
        a.button {
            background-color: #2a2a2a;
            color: #f0f0f0;
            text-decoration: none;
            padding: 1.3rem 3rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.6);
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.2s ease;
            user-select: none;
            border: 2px solid transparent;
        }
        a.button svg {
            width: 24px;
            height: 24px;
            fill: #f0f0f0;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }
        a.button:hover,
        a.button:focus {
            background-color: #3d5afe;
            box-shadow: 0 8px 20px rgba(61, 90, 254, 0.7);
            transform: translateY(-4px);
            outline: none;
            border-color: #304ffe;
            color: #fff;
        }
        a.button:hover svg,
        a.button:focus svg {
            transform: scale(1.2);
            fill: #fff;
        }
        footer {
            background-color: #1f1f1f;
            color: #888;
            text-align: center;
            padding: 1.2rem 1rem;
            font-weight: 400;
            font-size: 0.95rem;
            border-top: 1px solid #333;
            user-select: none;
        }
        @media (max-width: 600px) {
            main {
                flex-direction: column;
                max-width: 90%;
                padding: 3rem 1rem;
                gap: 1.8rem;
            }
            a.button {
                width: 100%;
                justify-content: center;
                font-size: 1.1rem;
                padding: 1.2rem 2rem;
            }
            a.button svg {
                width: 20px;
                height: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>CRUD de Personas</h1>
        <p>Gestión sencilla con PHP y MySQL</p>
    </header>

    <main>
        <a href="listar.php" class="button" title="Listar personas" role="button" aria-label="Listar personas">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M3 13h2v-2H3v2zm0-4h2V7H3v2zm0 8h2v-2H3v2zm4-8h14V7H7v2zm0 4h14v-2H7v2zm0 4h14v-2H7v2z"/>
            </svg>
            Listar Personas
        </a>
        <a href="insertar.php" class="button" title="Insertar persona" role="button" aria-label="Insertar persona">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
            </svg>
            Insertar Persona
        </a>
    </main>

    <footer>
        &copy; <?php echo date("Y"); ?> - Proyecto CRUD PHP
    </footer>
</body>
</html>
