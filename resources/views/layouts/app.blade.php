<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'MankPC') }} - Admin</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @fluxStyles
    </head>
    <body class="min-h-screen bg-zinc-50 dark:bg-zinc-900">
        <!-- Header -->
        <flux:header container class="border-b border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <flux:icon.computer-desktop class="w-8 h-8 text-blue-600" />
                <span class="text-xl font-bold">MankPC Admin</span>
            </a>

            <flux:spacer />

            <!-- Navegación -->
            <flux:navbar class="max-lg:hidden">
                <flux:navbar.item
                    icon="home"
                    :href="route('admin.dashboard')"
                    :current="request()->routeIs('admin.dashboard')"
                >
                    Dashboard
                </flux:navbar.item>
                <flux:navbar.item
                    icon="shopping-cart"
                    :href="route('admin.products.index')"
                    :current="request()->routeIs('admin.products.*')"
                >
                    Productos
                </flux:navbar.item>
                <flux:navbar.item
                    icon="wrench-screwdriver"
                    :href="route('admin.services.index')"
                    :current="request()->routeIs('admin.services.*')"
                >
                    Servicios
                </flux:navbar.item>
                <flux:navbar.item
                    icon="envelope"
                    :href="route('admin.inquiries.index')"
                    :current="request()->routeIs('admin.inquiries.*')"
                >
                    Consultas
                </flux:navbar.item>
            </flux:navbar>

            <!-- Menú de usuario -->
            @auth
                <flux:dropdown position="bottom" align="end">
                    <flux:button variant="ghost" size="sm">
                        {{ auth()->user()->name }}
                    </flux:button>

                    <flux:menu>
                        <flux:menu.item icon="cog" href="{{ route('profile.edit') }}">
                            Perfil
                        </flux:menu.item>
                        <flux:menu.separator />
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <flux:menu.item
                                as="button"
                                type="submit"
                                icon="arrow-right-start-on-rectangle"
                                class="w-full"
                            >
                                Cerrar Sesión
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            @endauth
        </flux:header>

        <!-- Contenido Principal -->
        <main>
            @yield('content')
        </main>

        @fluxScripts
    </body>
</html>
