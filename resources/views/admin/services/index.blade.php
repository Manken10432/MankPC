@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        {{-- Encabezado --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold">Gestión de Servicios</h1>
                <p class="text-gray-600 mt-1">Administra los servicios que ofreces</p>
            </div>
            <flux:button href="{{ route('admin.services.create') }}" variant="primary">
                <flux:icon.plus class="w-5 h-5" />
                Nuevo Servicio
            </flux:button>
        </div>

        {{-- Mensajes de éxito --}}
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg flex items-center gap-3">
                <flux:icon.check-circle class="w-6 h-6 text-green-600" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Tabla de servicios --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Orden
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Ícono
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Servicio
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estado
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($services as $service)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                #{{ $service->display_order }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-blue-100">
                                    @php
                                        $iconMap = [
                                            'network-wired' => 'wifi',
                                            'database' => 'arrow-down-tray',
                                            'wrench' => 'wrench-screwdriver',
                                            'cog' => 'cog',
                                        ];
                                        $icon = $iconMap[$service->icon] ?? $service->icon;
                                    @endphp
                                    <flux:icon name="{{ $icon }}" class="w-6 h-6 text-blue-600" />
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $service->name }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit($service->description, 80) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($service->is_active)
                                    <flux:badge color="green">Activo</flux:badge>
                                @else
                                    <flux:badge color="red">Inactivo</flux:badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <flux:button href="{{ route('admin.services.edit', $service) }}" variant="ghost" size="sm">
                                        <flux:icon.pencil class="w-4 h-4" />
                                    </flux:button>

                                    <form action="{{ route('admin.services.destroy', $service) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este servicio?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button type="submit" variant="ghost" size="sm" class="text-red-600">
                                            <flux:icon.trash class="w-4 h-4" />
                                        </flux:button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <flux:icon.wrench-screwdriver class="w-12 h-12 mx-auto mb-4 text-gray-400" />
                                <p class="text-lg">No hay servicios registrados</p>
                                <p class="mt-2">
                                    <a href="{{ route('admin.services.create') }}" class="text-blue-600 hover:underline">
                                        Crea tu primer servicio
                                    </a>
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        <div class="mt-6">
            {{ $services->links() }}
        </div>
    </div>
@endsection
