<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplicación Laravel AE_HO</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fafafa;
        }
        header, footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px;
        }
        a {
            color: white;
        }
    </style>
</head>
<body>
    <header>
        <h2>Aplicación Laravel AE_HO</h2>
        <nav>
            <a href="{{ route('productos.index') }}">Inicio</a>
        </nav>
    </header>

    <main style="min-height: 70vh;">
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} - Laravel AE_HO</p>
    </footer>
</body>
</html>
