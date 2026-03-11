@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        {{-- Encabezado --}}
        <div class="mb-6">
            <h1 class="text-3xl font-bold">Consultas de Contacto</h1>
            <p class="text-gray-600 mt-1">Gestiona las consultas recibidas desde el formulario público</p>
        </div>

        {{-- Mensajes de éxito --}}
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg flex items-center gap-3">
                <flux:icon.check-circle class="w-6 h-6 text-green-600" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Estadísticas --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <flux:icon.envelope class="w-12 h-12 text-blue-600" />
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Consultas</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <flux:icon.clock class="w-12 h-12 text-yellow-600" />
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Pendientes</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <flux:icon.check-circle class="w-12 h-12 text-green-600" />
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Respondidas</p>
                        <p class="text-2xl font-bold text-green-600">{{ $stats['responded'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filtros --}}
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <form method="GET" class="flex gap-4 items-end">
                <div class="flex-1">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Filtrar por Estado
                    </label>
                    <select
                        id="status"
                        name="status"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">Todos los estados</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendientes</option>
                        <option value="responded" {{ request('status') == 'responded' ? 'selected' : '' }}>Respondidas</option>
                    </select>
                </div>

                <flux:button type="submit" variant="primary">
                    <flux:icon.funnel class="w-5 h-5" />
                    Filtrar
                </flux:button>

                @if(request('status'))
                    <flux:button href="{{ route('admin.inquiries.index') }}" variant="ghost">
                        Limpiar
                    </flux:button>
                @endif
            </form>
        </div>

        {{-- Tabla de consultas --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Fecha
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Cliente
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Asunto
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
                    @forelse($inquiries as $inquiry)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $inquiry->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $inquiry->name }}</div>
                                <div class="text-sm text-gray-500">{{ $inquiry->email }}</div>
                                @if($inquiry->phone)
                                    <div class="text-sm text-gray-500">{{ $inquiry->phone }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $inquiry->subject }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit($inquiry->message, 60) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($inquiry->status === 'pending')
                                    <flux:badge color="yellow">Pendiente</flux:badge>
                                @else
                                    <flux:badge color="green">Respondida</flux:badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <flux:button href="{{ route('admin.inquiries.show', $inquiry) }}" variant="ghost" size="sm">
                                    <flux:icon.eye class="w-4 h-4" />
                                    Ver
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <flux:icon.inbox class="w-12 h-12 mx-auto mb-4 text-gray-400" />
                                <p class="text-lg">No hay consultas
                                    @if(request('status'))
                                        con estado "{{ request('status') }}"
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        <div class="mt-6">
            {{ $inquiries->links() }}
        </div>
    </div>
@endsection
