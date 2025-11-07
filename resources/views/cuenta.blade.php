@extends('layouts.app')

@section('title', 'Iniciar sesión | Cocobongos Music')

@section('content')
<div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-8 w-full max-w-md shadow-lg mx-auto my-12">

    <!-- Encabezado -->
    <div class="flex items-center justify-center mb-6">
        <i data-lucide="music" class="w-7 h-7 text-burdeosAccent"></i>
        <h1 class="text-xl font-semibold ml-2">Cocobongos Music</h1>
    </div>

    <h2 class="text-lg font-medium mb-6 text-center">Inicia sesión en tu cuenta</h2>

    <!-- Formulario decorativo -->
    <form class="space-y-5">
        <div>
            <label for="email" class="block text-sm text-neutral-400 mb-1">Correo electrónico</label>
            <input
                type="email"
                id="email"
                placeholder="tucorreo@example.com"
                class="w-full bg-neutral-900 border border-neutral-700 rounded-xl p-3 text-sm focus:outline-none focus:border-burdeosaccent transition"
            />
        </div>

        <div>
            <label for="password" class="block text-sm text-neutral-400 mb-1">Contraseña</label>
            <input
                type="password"
                id="password"
                placeholder="••••••••"
                class="w-full bg-neutral-900 border border-neutral-700 rounded-xl p-3 text-sm focus:outline-none focus:border-burdeosaccent transition"
            />
        </div>

        <!-- Recordarme decorativo -->
        <div class="flex items-center justify-between text-sm text-neutral-400">
            <label class="flex items-center gap-2">
                <input type="checkbox" class="accent-burdeosAccent" />
                Recordarme
            </label>
            <span class="hover:text-burdeosAccent transition cursor-pointer">¿Olvidaste tu contraseña?</span>
        </div>

        <!-- Botón decorativo -->
        <button
            type="button"
            class="w-full bg-burdeosAccent hover:bg-burdeosLight transition p-3 rounded-xl font-medium"
        >
            Iniciar sesión
        </button>

        <!-- Separador -->
        <div class="flex items-center my-4">
            <hr class="flex-1 border-neutral-800" />
            <span class="mx-3 text-neutral-500 text-xs">o</span>
            <hr class="flex-1 border-neutral-800" />
        </div>

        <!-- Botón alternativo decorativo -->
        <button
            type="button"
            class="w-full border border-neutral-700 hover:border-burdeosAccent transition p-3 rounded-xl flex items-center justify-center gap-2 text-sm"
        >
            <i data-lucide="user-plus" class="w-4 h-4 text-burdeosAccent"></i>
            Crear nueva cuenta
        </button>

        <!-- Volver al inicio -->
        <div class="text-center mt-6">
            <a href="{{ route('principal') }}" class="text-sm text-neutral-400 hover:text-burdeosAccent transition flex items-center justify-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Volver al inicio
            </a>
        </div>
    </form>
</div>
@endsection
