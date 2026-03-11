@extends('layouts.public')

@section('content')
    <div class="container mx-auto px-4 py-12">
        <div class="mb-12">
            <h1 class="text-4xl font-bold mb-4">Nuestros Servicios</h1>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Ofrecemos soluciones integrales en soporte técnico y servicios computacionales
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($services as $service)
                <flux:card class="hover:shadow-xl transition duration-300">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                                @php
                                    $iconMap = [
                                        'network-wired' => 'wifi',
                                        'database' => 'arrow-down-tray',
                                    ];
                                    $icon = $iconMap[$service->icon] ?? $service->icon;
                                @endphp
                                <flux:icon name="{{ $icon }}" class="h-6 w-6" />
                            </div>
                        </div>
                        <div class="flex-1">
                            <flux:heading size="lg">{{ $service->name }}</flux:heading>
                            <p class="text-gray-600 dark:text-gray-400 mt-2">{{ $service->description }}</p>
                        </div>
                    </div>
                </flux:card>
            @endforeach
        </div>

        <!-- CTA -->
        <div class="mt-16 bg-blue-50 dark:bg-blue-900 rounded-lg p-8 text-center">
            <h2 class="text-2xl font-bold mb-4">¿Interesado en alguno de nuestros servicios?</h2>
            <flux:button href="{{ route('contact.index') }}" variant="primary">
                Solicita Información
            </flux:button>
        </div>
    </div>
@endsection
