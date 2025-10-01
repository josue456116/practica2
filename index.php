<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>CRUD de Personas - Profesional Oscuro V2</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet" />
    <style>
        /* Reset */
        *, *::before, *::after {
            box-sizing: border-box;
        }
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Nunito', sans-serif;
            background-color: #121212;
            color: #e1e1e1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        header {
            background: linear-gradient(90deg, #0f2027, #203a43, #2c5364);
            padding: 2.5rem 1.5rem;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.7);
            border-bottom: 1px solid #2c5364;
            color: #f0f0f0;
        }
        header h1 {
            margin: 0;
            font-weight: 700;
            font-size: 2.8rem;
            letter-spacing: 0.06em;
            text-shadow: 0 2px 6px rgba(0,0,0,0.7);
        }
        header p {
            margin-top: 0.6rem;
            font-weight: 400;
            font-size: 1.15rem;
            color: #cfd8dc;
            text-shadow: 0 1px 3px rgba(0,0,0,0.5);
        }
        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 4rem 1rem;
            gap: 3rem;
            max-width: 700px;
            margin: 0 auto;
            flex-wrap: wrap;
        }
        a.button {
            background-color: #37474f;
            color: #eceff1;
            text-decoration: none;
            padding: 1.4rem 3.2rem;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1.25rem;
            box-shadow: 0 6px 18px rgba(55, 71, 79, 0.6);
            display: inline-flex;
            align-items: center;
            gap: 1.2rem;
            transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.25s ease;
            user-select: none;
            border: 2px solid transparent;
            cursor: pointer;
        }
        a.button svg {
            width: 26px;
            height: 26px;
            fill: #eceff1;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }
        a.button:hover,
        a.button:focus {
            background-color: #546e7a;
            box-shadow: 0 10px 28px rgba(84, 110, 122, 0.8);
            transform: translateY(-5px);
            outline: none;
            border-color: #90a4ae;
            color: #f0f4f8;
        }
        a.button:hover svg,
        a.button:focus svg {
            transform: scale(1.3);
            fill: #f0f4f8;
        }
        footer {
            background-color: #1c262b;
            color: #78909c;
            text-align: center;
            padding: 1.5rem 1rem;
            font-weight: 400;
            font-size: 1rem;
            border-top: 1px solid #2c5364;
            user-select: none;
        }
        @media (max-width: 600px) {
            main {
                flex-direction: column;
                max-width: 90%;
                padding: 3rem 1rem;
                gap: 2rem;
            }
            a.button {
                width: 100%;
                justify-content: center;
                font-size: 1.15rem;
                padding: 1.3rem 2.5rem;
            }
            a.button svg {
                width: 22px;
                height: 22px;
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
