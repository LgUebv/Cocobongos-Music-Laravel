@extends('layouts.app')

@section('title', 'Configuración | Studio Music')

@section('content')
<div class="bg-neutral-900 text-white font-sans min-h-screen flex flex-col">

  <!-- ===== HEADER ===== -->
  <header class="flex items-center justify-between px-6 py-4 border-b border-neutral-800">
    <div class="flex items-center gap-3">
      <i data-lucide="settings" class="w-6 h-6 text-burdeosAccent"></i>
      <h1 class="text-lg font-semibold">Configuración</h1>
    </div>
    <a href="{{ route('principal') }}" class="text-sm hover:text-burdeosAccent transition flex items-center gap-2">
      <i data-lucide="arrow-left"></i> Volver a inicio
    </a>
  </header>

  <!-- ===== CONTENIDO ===== -->
  <main class="flex-1 p-6 overflow-y-auto space-y-6">

    <!-- Sección de cuenta -->
    <section class="bg-neutral-950 border border-neutral-800 rounded-2xl p-5 hover:border-burdeosAccent transition">
      <h2 class="text-lg font-semibold mb-3 flex items-center gap-2">
        <i data-lucide="user-cog" class="w-5 h-5 text-burdeosAccent"></i>
        Cuenta
      </h2>
      <div class="space-y-2 text-sm text-neutral-300">
        <p>Editar perfil</p>
        <p>Cambiar contraseña</p>
        <p>Privacidad y seguridad</p>
        <p>Administrar dispositivos conectados</p>
      </div>
    </section>

    <!-- Sección de apariencia -->
    <section class="bg-neutral-950 border border-neutral-800 rounded-2xl p-5 hover:border-burdeosAccent transition">
      <h2 class="text-lg font-semibold mb-3 flex items-center gap-2">
        <i data-lucide="palette" class="w-5 h-5 text-burdeosAccent"></i>
        Apariencia
      </h2>
      <div class="space-y-2 text-sm text-neutral-300">
        <p>Tema oscuro / claro</p>
        <p>Tamaño de fuente</p>
        <p>Color de acento</p>
      </div>
    </section>

    <!-- Sección de notificaciones -->
    <section class="bg-neutral-950 border border-neutral-800 rounded-2xl p-5 hover:border-burdeosAccent transition">
      <h2 class="text-lg font-semibold mb-3 flex items-center gap-2">
        <i data-lucide="bell" class="w-5 h-5 text-burdeosAccent"></i>
        Notificaciones
      </h2>
      <div class="space-y-2 text-sm text-neutral-300">
        <p>Notificaciones por correo</p>
        <p>Alertas en la aplicación</p>
        <p>Recordatorios de actividad</p>
      </div>
    </section>

    <!-- Sección avanzada -->
    <section class="bg-neutral-950 border border-neutral-800 rounded-2xl p-5 hover:border-burdeosAccent transition">
      <h2 class="text-lg font-semibold mb-3 flex items-center gap-2">
        <i data-lucide="cpu" class="w-5 h-5 text-burdeosAccent"></i>
        Opciones Avanzadas
      </h2>
      <div class="space-y-2 text-sm text-neutral-300">
        <p>Reiniciar configuración</p>
        <p>Ver historial de uso</p>
        <p>Depuración y datos</p>
      </div>
    </section>

  </main>

  <!-- ===== FOOTER ===== -->
  <footer class="text-center py-4 text-sm text-neutral-500 border-t border-neutral-800">
    © 2025 Studio Music — Todos los derechos reservados.
  </footer>
</div>
@endsection
