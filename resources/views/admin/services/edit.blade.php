@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
            <span class="mx-2">/</span>
            <a href="{{ route('admin.services.index') }}" class="text-blue-600 hover:underline">Servicios</a>
            <span class="mx-2">/</span>
            <span class="text-gray-600">Editar</span>
        </nav>

        {{-- Encabezado --}}
        <div class="mb-6">
            <h1 class="text-3xl font-bold">Editar Servicio</h1>
            <p class="text-gray-600 mt-1">{{ $service->name }}</p>
        </div>

        {{-- Formulario --}}
        <div class="bg-white rounded-lg shadow p-8">
            <form action="{{ route('admin.services.update', $service) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    {{-- Nombre --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre del Servicio <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $service->name) }}"
                            required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                        >
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Slug --}}
                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                            Slug (URL amigable) <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="slug"
                            name="slug"
                            value="{{ old('slug', $service->slug) }}"
                            required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('slug') border-red-500 @enderror"
                        >
                        @error('slug')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Descripción --}}
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Descripción <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                        >{{ old('description', $service->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ícono y Orden --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Ícono --}}
                        <div>
                            <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                                Ícono (Heroicons) <span class="text-red-500">*</span>
                            </label>
                            <select
                                id="icon"
                                name="icon"
                                required
                                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('icon') border-red-500 @enderror"
                            >
                                <option value="wrench-screwdriver" {{ old('icon', $service->icon) == 'wrench-screwdriver' ? 'selected' : '' }}>🔧 Reparación</option>
                                <option value="wifi" {{ old('icon', $service->icon) == 'wifi' ? 'selected' : '' }}>📶 Redes</option>
                                <option value="arrow-down-tray" {{ old('icon', $service->icon) == 'arrow-down-tray' ? 'selected' : '' }}>💾 Instalación</option>
                                <option value="shield-check" {{ old('icon', $service->icon) == 'shield-check' ? 'selected' : '' }}>🛡️ Seguridad</option>
                                <option value="server" {{ old('icon', $service->icon) == 'server' ? 'selected' : '' }}>🖥️ Servidores</option>
                                <option value="cog" {{ old('icon', $service->icon) == 'cog' ? 'selected' : '' }}>⚙️ Mantenimiento</option>
                            </select>
                            @error('icon')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Orden --}}
                        <div>
                            <label for="display_order" class="block text-sm font-medium text-gray-700 mb-2">
                                Orden de Visualización
                            </label>
                            <input
                                type="number"
                                id="display_order"
                                name="display_order"
                                value="{{ old('display_order', $service->display_order) }}"
                                min="0"
                                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('display_order') border-red-500 @enderror"
                            >
                            @error('display_order')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Estado Activo --}}
                    <div class="flex items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input
                            type="checkbox"
                            id="is_active"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $service->is_active) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                        >
                        <label for="is_active" class="ml-2 block text-sm text-gray-700">
                            Servicio activo (visible en el sitio público)
                        </label>
                    </div>

                    {{-- Botones --}}
                    <div class="flex gap-4 pt-6 border-t">
                        <flux:button type="submit" variant="primary">
                            <flux:icon.check class="w-5 h-5" />
                            Guardar Cambios
                        </flux:button>

                        <flux:button href="{{ route('admin.services.index') }}" variant="ghost">
                            Cancelar
                        </flux:button>
                    </div>
                </div>
            </form>

            {{-- Botón eliminar (separado) --}}
            <div class="mt-6 pt-6 border-t">
                <form action="{{ route('admin.services.destroy', $service) }}"
                      method="POST"
                      onsubmit="return confirm('¿Estás seguro de eliminar este servicio? Esta acción no se puede deshacer.');">
                    @csrf
                    @method('DELETE')
                    <flux:button type="submit" variant="danger">
                        <flux:icon.trash class="w-5 h-5" />
                        Eliminar Servicio
                    </flux:button>
                </form>
            </div>
        </div>
    </div>
@endsection
