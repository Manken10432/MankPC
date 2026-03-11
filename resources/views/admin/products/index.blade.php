@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        {{-- Encabezado --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold">Gestión de Productos</h1>
                <p class="text-gray-600 mt-1">Administra tu catálogo de productos</p>
            </div>
            <flux:button href="{{ route('admin.products.create') }}" variant="primary">
                <flux:icon.plus class="w-5 h-5" />
                Nuevo Producto
            </flux:button>
        </div>

        {{-- Mensajes de éxito --}}
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg flex items-center gap-3">
                <flux:icon.check-circle class="w-6 h-6 text-green-600" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Tabla de productos --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Imagen
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Producto
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Categoría
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Precio
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Stock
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
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-16 h-16 object-cover rounded">
                                @else
                                    <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                        <flux:icon.photo class="w-8 h-8 text-gray-400" />
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit($product->description, 50) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <flux:badge color="blue">{{ $product->category->name }}</flux:badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">
                                ${{ number_format($product->price, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($product->stock > 10)
                                    <span class="text-green-600">{{ $product->stock }}</span>
                                @elseif($product->stock > 0)
                                    <span class="text-yellow-600">{{ $product->stock }}</span>
                                @else
                                    <span class="text-red-600">Agotado</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($product->is_active)
                                    <flux:badge color="green">Activo</flux:badge>
                                @else
                                    <flux:badge color="red">Inactivo</flux:badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <flux:button href="{{ route('admin.products.edit', $product) }}" variant="ghost" size="sm">
                                        <flux:icon.pencil class="w-4 h-4" />
                                    </flux:button>

                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este producto?');"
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
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <flux:icon.shopping-cart class="w-12 h-12 mx-auto mb-4 text-gray-400" />
                                <p class="text-lg">No hay productos registrados</p>
                                <p class="mt-2">
                                    <a href="{{ route('admin.products.create') }}" class="text-blue-600 hover:underline">
                                        Crea tu primer producto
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
            {{ $products->links() }}
        </div>
    </div>
@endsection
