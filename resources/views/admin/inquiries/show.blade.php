@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
            <span class="mx-2">/</span>
            <a href="{{ route('admin.inquiries.index') }}" class="text-blue-600 hover:underline">Consultas</a>
            <span class="mx-2">/</span>
            <span class="text-gray-600">Detalle</span>
        </nav>

        {{-- Encabezado con estado --}}
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold">Consulta #{{ $inquiry->id }}</h1>
                <p class="text-gray-600 mt-1">Recibida el {{ $inquiry->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                @if($inquiry->status === 'pending')
                    <flux:badge color="yellow" size="lg">Pendiente</flux:badge>
                @else
                    <flux:badge color="green" size="lg">Respondida</flux:badge>
                @endif
            </div>
        </div>

        {{-- Mensajes de éxito --}}
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg flex items-center gap-3">
                <flux:icon.check-circle class="w-6 h-6 text-green-600" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Información del cliente --}}
        <div class="bg-white rounded-lg shadow p-8 mb-6">
            <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                <flux:icon.user class="w-6 h-6 text-blue-600" />
                Información del Cliente
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Nombre</label>
                    <p class="text-lg">{{ $inquiry->name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                    <p class="text-lg">
                        <a href="mailto:{{ $inquiry->email }}" class="text-blue-600 hover:underline">
                            {{ $inquiry->email }}
                        </a>
                    </p>
                </div>

                @if($inquiry->phone)
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Teléfono</label>
                        <p class="text-lg">
                            <a href="tel:{{ $inquiry->phone }}" class="text-blue-600 hover:underline">
                                {{ $inquiry->phone }}
                            </a>
                        </p>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Fecha de Contacto</label>
                    <p class="text-lg">{{ $inquiry->created_at->format('d/m/Y H:i:s') }}</p>
                </div>
            </div>
        </div>

        {{-- Contenido de la consulta --}}
        <div class="bg-white rounded-lg shadow p-8 mb-6">
            <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                <flux:icon.envelope class="w-6 h-6 text-blue-600" />
                Contenido de la Consulta
            </h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Asunto</label>
                    <p class="text-lg font-semibold">{{ $inquiry->subject }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-2">Mensaje</label>
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <p class="text-gray-900 whitespace-pre-wrap">{{ $inquiry->message }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cambiar estado --}}
        <div class="bg-white rounded-lg shadow p-8">
            <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                <flux:icon.arrow-path class="w-6 h-6 text-blue-600" />
                Cambiar Estado
            </h2>

            <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Estado de la Consulta
                        </label>
                        <select
                            name="status"
                            class="w-full md:w-1/2 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="pending" {{ $inquiry->status === 'pending' ? 'selected' : '' }}>
                                Pendiente
                            </option>
                            <option value="responded" {{ $inquiry->status === 'responded' ? 'selected' : '' }}>
                                Respondida
                            </option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-4 border-t">
                        <flux:button type="submit" variant="primary">
                            <flux:icon.check class="w-5 h-5" />
                            Actualizar Estado
                        </flux:button>

                        <flux:button href="{{ route('admin.inquiries.index') }}" variant="ghost">
                            Volver a la Lista
                        </flux:button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Acciones rápidas --}}
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="font-semibold text-blue-900 mb-3">Acciones Sugeridas</h3>
            <div class="flex flex-wrap gap-4">
                <a href="mailto:{{ $inquiry->email }}?subject=Re: {{ $inquiry->subject }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <flux:icon.envelope class="w-5 h-5" />
                    Responder por Email
                </a>

                @if($inquiry->phone)
                    <a href="tel:{{ $inquiry->phone }}"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <flux:icon.phone class="w-5 h-5" />
                        Llamar al Cliente
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
