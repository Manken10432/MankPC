@extends('layouts.public')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl">
                <h1 class="text-5xl font-bold mb-4">MankPC</h1>
                <p class="text-xl mb-6">Soporte técnico, servicios de computación y venta de equipos de alta calidad</p>
                <div class="flex gap-4">
                    <flux:button href="{{ route('products.index') }}" variant="primary">
                        Ver Catálogo
                    </flux:button>
                    <flux:button href="{{ route('contact.index') }}" variant="ghost">
                        Contacto
                    </flux:button>
                </div>
            </div>
        </div>
    </section>

    <!-- Servicios Destacados -->
    <section class="py-16 bg-gray-50 dark:bg-gray-900">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-12 text-center">Nuestros Servicios</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($services as $service)
                    <flux:card class="text-center hover:shadow-lg transition">
                        <div class="mb-4">
                            @php
                                $iconMap = [
                                    'network-wired' => 'wifi',
                                    'database' => 'arrow-down-tray',
                                ];
                                $icon = $iconMap[$service->icon] ?? $service->icon;
                            @endphp
                            <flux:icon name="{{ $icon }}" class="w-12 h-12 mx-auto text-blue-600" />
                        </div>
                        <flux:heading size="sm">{{ $service->name }}</flux:heading>
                        <flux:text class="mt-2 text-sm">{{ $service->description }}</flux:text>
                    </flux:card>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Productos Destacados -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-12 text-center">Productos Destacados</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products->take(8) as $product)
                    <flux:card class="hover:shadow-lg transition">
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-40 object-cover rounded mb-4">
                        @else
                            <div class="w-full h-40 bg-gray-200 rounded mb-4 flex items-center justify-center">
                                <flux:icon name="photo" class="w-8 h-8 text-gray-400" />
                            </div>
                        @endif
                        
                        <flux:heading size="sm">{{ $product->name }}</flux:heading>
                        
                        <div class="flex items-center gap-2 mt-2">
                            <flux:badge color="blue">{{ $product->category->name }}</flux:badge>
                            <span class="text-lg font-bold text-green-600">${{ $product->price }}</span>
                        </div>
                        
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">{{ \Str::limit($product->description, 60) }}</p>
                        
                        <flux:button href="{{ route('products.index') }}" variant="primary" class="w-full mt-4">
                            Ver Catálogo
                        </flux:button>
                    </flux:card>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="bg-blue-600 text-white py-12 mt-12">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">¿Necesitas ayuda con tu computadora?</h2>
            <p class="text-lg mb-6">Contáctanos hoy y recibe una consulta gratuita</p>
            <flux:button href="{{ route('contact.index') }}" variant="ghost" class="text-white border-white hover:bg-white hover:text-blue-600">
                Enviar Consulta
            </flux:button>
        </div>
    </section>
@endsection
