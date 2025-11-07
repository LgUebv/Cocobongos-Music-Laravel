@extends('layouts.app')

@section('title', 'Inicio | Cocobongos Music')

@section('content')
<body class="bg-neutral-900 text-white flex h-screen overflow-hidden font-sans">

<div class="flex h-screen bg-neutral-900 text-white">
    <!-- ===== Sidebar ===== -->
    <aside id="sidebar" class="bg-neutral-950 flex flex-col justify-between p-4 border-r border-neutral-800
                w-64 lg:w-64 md:w-56 sm:w-full fixed lg:static h-full z-50
                transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <div>
            <!-- Título + icono + botón cerrar -->
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-lg font-semibold">Mi Biblioteca</h1>
                <div class="flex items-center gap-2">
                    <button class="p-1.5 rounded-full hover:bg-burdeosAccent transition">
                        <i data-lucide="plus"></i>
                    </button>
                    <!-- Botón cerrar (solo visible en móvil) -->
                    <button id="closeSidebar" class="lg:hidden p-1.5 rounded-full hover:bg-burdeosAccent transition">
                        <i data-lucide="x"></i>
                    </button>
                </div>
            </div>

            <!-- Botones de navegación -->
            <div class="flex gap-2 mb-4">
                <button class="flex-1 bg-burdeos py-1.5 rounded-lg text-sm hover:bg-burdeosAccent transition font-medium" data-target="playlists">Playlists</button>
                <button class="flex-1 bg-neutral-800 py-1.5 rounded-lg text-sm hover:bg-burdeosAccent transition" data-target="artistas">Artistas</button>
                <button class="flex-1 bg-neutral-800 py-1.5 rounded-lg text-sm hover:bg-burdeosAccent transition" data-target="albumes">Álbumes</button>
            </div>

            <!-- Barra de búsqueda -->
            <div class="relative mb-6">
                <i data-lucide="search" class="absolute left-2.5 top-2.5 w-4 h-4 text-neutral-400"></i>
                <input type="text" placeholder="Buscar..." class="bg-neutral-800 w-full pl-8 py-2 rounded-lg text-sm placeholder-neutral-400 focus:outline-none focus:ring-1 focus:ring-burdeosAccent" />
            </div>

            <!-- Contenido lateral -->
            <div class="space-y-2 overflow-y-auto max-h-[calc(100vh-320px)] pr-2">
                <!-- Playlists -->
                <div id="playlists" class="content-section space-y-2">
                    <div class="bg-burdeosLight hover:bg-burdeosAccent rounded-lg p-3 transition">
                        <h3 class="text-sm font-medium flex justify-between">Mis Me Gusta <span>💗</span></h3>
                    </div>
                    <div class="bg-neutral-800 hover:bg-burdeosAccent rounded-lg p-3 transition">
                        <h3 class="text-sm font-medium">Chidas</h3>
                        <p class="text-xs text-neutral-400">nomás porque sí</p>
                    </div>
                    <div class="bg-neutral-800 hover:bg-burdeosAccent rounded-lg p-3 transition">
                        <h3 class="text-sm font-medium">Tumbadas</h3>
                        <p class="text-xs text-neutral-400">como la mollera de mi compa</p>
                    </div>
                    <div class="bg-neutral-800 hover:bg-burdeosAccent rounded-lg p-3 transition">
                        <h3 class="text-sm font-medium">Lo Mejor de la Arrolladora</h3>
                        <p class="text-xs text-neutral-400">creada por cocobongos music</p>
                    </div>
                </div>

                <!-- Artistas -->
                <div id="artistas" class="content-section hidden space-y-2">
                    <div class="bg-neutral-800 hover:bg-burdeosAccent rounded-lg p-3 transition">
                        <h3 class="text-sm font-medium">Daft Punk</h3>
                    </div>
                    <div class="bg-neutral-800 hover:bg-burdeosAccent rounded-lg p-3 transition">
                        <h3 class="text-sm font-medium">Arrolladora Banda El Limón</h3>
                    </div>
                    <div class="bg-neutral-800 hover:bg-burdeosAccent rounded-lg p-3 transition">
                        <a href="https://www.youtube.com/@zeusgamer8003" target="_blank">
                            <h3 class="text-sm font-medium">Master Zeus</h3>
                        </a>
                    </div>
                </div>

                <!-- Álbumes -->
                <div id="albumes" class="content-section hidden space-y-2">
                    <div class="bg-neutral-800 hover:bg-burdeosAccent rounded-lg p-3 transition">
                        <h3 class="text-sm font-medium">Discovery</h3>
                    </div>
                    <div class="bg-neutral-800 hover:bg-burdeosAccent rounded-lg p-3 transition">
                        <h3 class="text-sm font-medium">Random Access Memories</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Íconos inferiores -->
        <div class="flex flex-col gap-3 mt-6">
            <a href="{{ route('configuracion') }}" class="p-2 rounded-lg hover:bg-burdeosAccent flex items-center gap-2">
                <i data-lucide="settings" class="w-5 h-5"></i>
                <span class="text-sm">Configuración</span>
            </a>
            <button class="p-2 rounded-lg hover:bg-burdeosAccent flex items-center gap-2">
                <i data-lucide="more-horizontal" class="w-5 h-5"></i>
                <span class="text-sm">Más</span>
            </button>
        </div>
    </aside>

    <!-- Fondo oscuro detrás del sidebar (móvil) -->
    <div id="overlay" class="fixed inset-0 bg-black/60 z-40 hidden lg:hidden"></div>

    <!-- ===== Contenedor principal ===== -->
    <main class="flex-1 flex flex-col overflow-hidden">
        <!-- Barra superior -->
        <header class="flex items-center justify-between px-6 py-4 border-b border-neutral-800">
            <div class="flex items-center gap-3">
                <button id="openSidebar" class="lg:hidden p-2 rounded-lg hover:bg-burdeosAccent transition">
                    <i data-lucide="menu"></i>
                </button>
                <div class="flex-1 max-w-2xl">
                    <input type="text" placeholder="¿Qué quieres escuchar?..." class="w-full bg-neutral-800 rounded-full py-2 px-4 text-sm placeholder-neutral-400 focus:outline-none focus:ring-1 focus:ring-burdeosAccent" />
                </div>
            </div>

            <div class="flex items-center gap-3 text-neutral-400">
                <i data-lucide="bell" class="hover:text-burdeosAccent cursor-pointer transition"></i>
                <a href="{{ route('cuenta') }}">
                    <i data-lucide="user" class="hover:text-burdeosAccent cursor-pointer transition"></i>
                </a>
            </div>
        </header>

        <!-- Contenedor scrollable principal -->
        <section class="flex-1 overflow-y-auto p-6 space-y-10">
            <!-- Sección 1 -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Te puede gustar</h2>
                <div class="flex gap-4 overflow-x-auto [&::-webkit-scrollbar]:hidden snap-x snap-mandatory scroll-smooth">
                    <img src=" {{ asset('resources/album1.png') }} " class="w-48 h-48 rounded-xl object-cover hover:scale-105 hover:ring-2 hover:ring-burdeosAccent transition-transform" />
                    <img src=" {{ asset('resources/album2.png') }} " class="w-48 h-48 rounded-xl object-cover hover:scale-105 hover:ring-2 hover:ring-burdeosAccent transition-transform" />
                    <img src=" {{ asset('resources/album3.png') }} " class="w-48 h-48 rounded-xl object-cover hover:scale-105 hover:ring-2 hover:ring-burdeosAccent transition-transform" />
                    <img src=" {{ asset('resources/album4.png') }} " class="w-48 h-48 rounded-xl object-cover hover:scale-105 hover:ring-2 hover:ring-burdeosAccent transition-transform" />
                    <img src=" {{ asset('resources/album5.png') }} " class="w-48 h-48 rounded-xl object-cover hover:scale-105 hover:ring-2 hover:ring-burdeosAccent transition-transform sm:w-full md:w-auto" />
                    <img src=" {{ asset('resources/album6.png') }} " class="w-48 h-48 rounded-xl object-cover hover:scale-105 hover:ring-2 hover:ring-burdeosAccent transition-transform sm:w-full md:w-auto" />
                    <img src=" {{ asset('resources/album7.png') }} " class="w-48 h-48 rounded-xl object-cover hover:scale-105 hover:ring-2 hover:ring-burdeosAccent transition-transform sm:w-full md:w-auto" />
                    <img src=" {{ asset('resources/album8.png') }} " class="w-48 h-48 rounded-xl object-cover hover:scale-105 hover:ring-2 hover:ring-burdeosAccent transition-transform sm:w-full md:w-auto" />
                    <img src=" {{ asset('resources/album9.png') }} " class="w-48 h-48 rounded-xl object-cover hover:scale-105 hover:ring-2 hover:ring-burdeosAccent transition-transform sm:w-full md:w-auto" />
                    <img src=" {{ asset('resources/album10.png') }} " class="w-48 h-48 rounded-xl object-cover hover:scale-105 hover:ring-2 hover:ring-burdeosAccent transition-transform sm:w-full md:w-auto" />
                </div>
            </div>

            <!-- Sección 2 -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Porque escuchaste Daft Punk</h2>
                <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-4">
                    <div class="bg-neutral-800 rounded-lg p-4 hover:bg-burdeosAccent transition">
                        <img src="{{ asset('resources/RandomAccessMemory.png') }}" class="w-full h-36 object-cover rounded-lg mb-3" />
                        <h3 class="font-semibold text-sm">Random Access Memories</h3>
                        <p class="text-xs text-neutral-300 mt-1">Un homenaje al sonido analógico y a la música disco de los 70s y 80s.</p>
                                    <p class="text-xs text-neutral-300 mt-1">Combina instrumentos reales con electrónica moderna, destacando temas como Get Lucky y Instant Crush.</p>
                    </div>
                    <div class="bg-neutral-800 rounded-lg p-4 hover:bg-burdeosAccent transition">
                        <img src="{{ asset('resources/HumanAfterAll.png') }}" class="w-full h-36 object-cover rounded-lg mb-3" />
                        <h3 class="font-semibold text-sm">Human After All</h3>
                        <p class="text-xs text-neutral-300 mt-1">Un álbum más crudo y minimalista, enfocado en riffs repetitivos y energía robótica.</p>
                        <p class="text-xs text-neutral-300 mt-1">Explora la relación entre humanos y máquinas con un tono más oscuro y experimental.</p>
                    </div>
                    <div class="bg-neutral-800 rounded-lg p-4 hover:bg-burdeosAccent transition">
                        <img src="{{ asset('resources/Discovery.jpg') }}" class="w-full h-36 object-cover rounded-lg mb-3" />
                        <h3 class="font-semibold text-sm">Discovery</h3>
                        <p class="text-xs text-neutral-300 mt-1">Un viaje nostálgico que fusiona funk, disco y electrónica moderna. Celebrado por su energía luminosa y temas icónicos como One More Time y Digital Love.</p>

                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

    <script>
        // Scroll horizontal con rueda del mouse
        const scrollContainer = document.querySelector('.overflow-x-auto');
        if (scrollContainer) {
            scrollContainer.addEventListener('wheel', (e) => {
                const isTrackpad = Math.abs(e.deltaX) > 0 || Math.abs(e.deltaY) < 15;
                if (!isTrackpad) {
                    e.preventDefault();
                    scrollContainer.scrollLeft += e.deltaY;
                }
            }, { passive: false });
        }

        // Alternar secciones
        const navButtons = document.querySelectorAll('[data-target]');
        const sections = document.querySelectorAll('.content-section');
        navButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-target');
                sections.forEach(sec => sec.classList.add('hidden'));
                document.getElementById(target).classList.remove('hidden');
                navButtons.forEach(b => b.classList.remove('bg-burdeos', 'font-medium'));
                navButtons.forEach(b => b.classList.add('bg-neutral-800'));
                btn.classList.add('bg-burdeos', 'font-medium');
            });
        });

        // Sidebar responsive
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const openSidebar = document.getElementById('openSidebar');
        const closeSidebar = document.getElementById('closeSidebar');

        openSidebar.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });
        closeSidebar.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    </script>
</body>
@endsection
