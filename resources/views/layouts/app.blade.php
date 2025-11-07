<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cocobongos Music')</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Configuración de colores -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        burdeos: "#2B002A",
                        burdeosLight: "#3F0040",
                        burdeosAccent: "#5C0060",
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-neutral-900 text-white font-sans">
    @yield('content')

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
