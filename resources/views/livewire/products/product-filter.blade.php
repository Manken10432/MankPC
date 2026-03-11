<div class="container mx-auto px-4 py-12">
    {{-- Encabezado --}}
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-4">Catálogo de Productos</h1>
        <p class="text-lg text-gray-600">Encuentra el equipo perfecto para tus necesidades</p>
    </div>

    {{-- Filtros --}}
    <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            {{-- Búsqueda en tiempo real --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
                <input
                    type="text"
                    wire:model.live="search"
                    placeholder="Nombre del producto..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>

            {{-- Filtro por categoría --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Categoría</label>
                <select
                    wire:model.live="categoryId"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Precio mínimo --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Precio Mín: ${{ number_format($minPrice, 0) }}</label>
                <input
                    type="range"
                    wire:model.live="minPrice"
                    min="0"
                    max="5000"
                    step="100"
                    class="w-full"
                >
            </div>

            {{-- Precio máximo --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Precio Máx: ${{ number_format($maxPrice, 0) }}</label>
                <input
                    type="range"
                    wire:model.live="maxPrice"
                    min="0"
                    max="10000"
                    step="100"
                    class="w-full"
                >
            </div>
        </div>

        {{-- Botón reset --}}
        <div class="mt-4">
            <button
                wire:click="resetFilters"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition"
            >
                Limpiar Filtros
            </button>
        </div>
    </div>

    {{-- Contador de resultados --}}
    <div class="mb-4">
        <p class="text-gray-600">
            Se encontraron <span class="font-bold text-blue-600">{{ $products->count() }}</span> productos
        </p>
    </div>

    {{-- Grid de productos --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <flux:card class="hover:shadow-lg transition">
                {{-- Imagen del producto --}}
                @if($product->image)
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-48 object-cover rounded-t-lg">
                @else
                    <div class="w-full h-48 bg-gray-200 rounded-t-lg flex items-center justify-center">
                        <flux:icon.photo class="w-12 h-12 text-gray-400" />
                    </div>
                @endif

                {{-- Info del producto --}}
                <div class="p-4">
                    <flux:heading size="sm">{{ $product->name }}</flux:heading>

                    <div class="mt-2">
                        <flux:badge color="blue" size="sm">{{ $product->category->name }}</flux:badge>
                    </div>

                    <p class="text-sm text-gray-600 mt-2 line-clamp-2">
                        {{ $product->description }}
                    </p>

                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-2xl font-bold text-green-600">
                            ${{ number_format($product->price, 2) }}
                        </span>

                        @if($product->stock > 0)
                            <span class="text-sm text-green-600">En stock: {{ $product->stock }}</span>
                        @else
                            <span class="text-sm text-red-600">Agotado</span>
                        @endif
                    </div>
                </div>
            </flux:card>
        @empty
            <div class="col-span-full text-center py-12">
                <flux:icon.exclamation-circle class="w-16 h-16 text-gray-400 mx-auto mb-4" />
                <p class="text-xl text-gray-600">No se encontraron productos</p>
                <p class="text-gray-500 mt-2">Intenta ajustar los filtros de búsqueda</p>
            </div>
        @endforelse
    </div>

    {{-- Loading indicator (se muestra mientras procesa) --}}
    <div wire:loading class="fixed bottom-4 right-4 bg-blue-600 text-white px-6 py-3 rounded-lg shadow-lg">
        <div class="flex items-center gap-2">
            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Actualizando...</span>
        </div>
    </div>
</div>
