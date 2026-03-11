<?php

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    // Propiedades públicas (se sincronizan con el frontend)
    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'cat')]
    public string $categorySlug = '';

    #[Url(as: 'min')]
    public string $minPrice = '';

    #[Url(as: 'max')]
    public string $maxPrice = '';

    // Método que se ejecuta cuando cambia cualquier propiedad
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategorySlug(): void
    {
        $this->resetPage();
    }

    public function updatingMinPrice(): void
    {
        $this->resetPage();
    }

    public function updatingMaxPrice(): void
    {
        $this->resetPage();
    }

    // Método para limpiar todos los filtros
    public function clearFilters(): void
    {
        $this->reset(['search', 'categorySlug', 'minPrice', 'maxPrice']);
        $this->resetPage();
    }

    // Método para aplicar filtro de categoría
    public function filterByCategory(string $slug): void
    {
        $this->categorySlug = $slug;
        $this->resetPage();
    }

    // Propiedad computada para categorías
    #[Computed]
    public function categories()
    {
        return Category::where('is_active', true)
            ->withCount('products')
            ->get();
    }

    // Propiedad computada para productos
    #[Computed]
    public function products()
    {
        return Product::with('category')
            ->where('is_active', true)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('description', 'like', "%{$this->search}%");
                });
            })
            ->when($this->categorySlug, function ($query) {
                $query->whereHas('category', function ($q) {
                    $q->where('slug', $this->categorySlug);
                });
            })
            ->when($this->minPrice, function ($query) {
                $query->where('price', '>=', $this->minPrice);
            })
            ->when($this->maxPrice, function ($query) {
                $query->where('price', '<=', $this->maxPrice);
            })
            ->latest()
            ->paginate(12);
    }
};
?>

<div class="container mx-auto px-4 py-12">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-4">Catálogo de Productos</h1>
        <p class="text-lg text-gray-600 dark:text-gray-400">
            Explora nuestro amplio catálogo de equipos, periféricos y accesorios
        </p>
    </div>

    <!-- Filtros -->
    <div class="mb-8 space-y-4">
        <!-- Barra de búsqueda -->
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    type="text"
                    placeholder="Buscar productos..."
                    icon="magnifying-glass"
                />
            </div>

            <!-- Filtros de precio -->
            <div class="flex gap-2">
                <flux:input
                    wire:model.live.debounce.500ms="minPrice"
                    type="number"
                    placeholder="Precio mín."
                    class="w-32"
                />
                <flux:input
                    wire:model.live.debounce.500ms="maxPrice"
                    type="number"
                    placeholder="Precio máx."
                    class="w-32"
                />
            </div>

            <!-- Botón limpiar filtros -->
            @if($search || $categorySlug || $minPrice || $maxPrice)
                <flux:button wire:click="clearFilters" variant="ghost" icon="x-mark">
                    Limpiar
                </flux:button>
            @endif
        </div>

        <!-- Filtro por categoría -->
        <div class="flex flex-wrap gap-2">
            <flux:button
                wire:click="filterByCategory('')"
                variant="{{ $categorySlug === '' ? 'primary' : 'ghost' }}"
            >
                Todos
            </flux:button>
            @foreach($this->categories as $category)
                <flux:button
                    wire:click="filterByCategory('{{ $category->slug }}')"
                    variant="{{ $categorySlug === $category->slug ? 'primary' : 'ghost' }}"
                >
                    {{ $category->name }} ({{ $category->products_count }})
                </flux:button>
            @endforeach
        </div>

        <!-- Indicador de filtros activos -->
        @if($search || $categorySlug || $minPrice || $maxPrice)
            <div class="flex flex-wrap gap-2 items-center text-sm text-gray-600 dark:text-gray-400">
                <span>Filtrando por:</span>
                @if($search)
                    <flux:badge color="blue">Búsqueda: "{{ $search }}"</flux:badge>
                @endif
                @if($categorySlug)
                    <flux:badge color="green">
                        {{ $this->categories->firstWhere('slug', $categorySlug)?->name }}
                    </flux:badge>
                @endif
                @if($minPrice)
                    <flux:badge color="purple">Desde ${{ $minPrice }}</flux:badge>
                @endif
                @if($maxPrice)
                    <flux:badge color="purple">Hasta ${{ $maxPrice }}</flux:badge>
                @endif
            </div>
        @endif
    </div>

    <!-- Estado de carga -->
    <div wire:loading class="mb-4">
        <flux:callout icon="arrow-path" variant="info">
            Buscando productos...
        </flux:callout>
    </div>

    <!-- Grid de productos -->
    @if($this->products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6" wire:loading.class="opacity-50">
            @foreach($this->products as $product)
                <flux:card class="hover:shadow-lg transition flex flex-col" wire:key="product-{{ $product->id }}">
                    <!-- Imagen -->
                    @if($product->image)
                        <img
                            src="{{ $product->image }}"
                            alt="{{ $product->name }}"
                            class="w-full h-40 object-cover rounded mb-4"
                        >
                    @else
                        <div class="w-full h-40 bg-gray-200 dark:bg-gray-700 rounded mb-4 flex items-center justify-center">
                            <flux:icon name="photo" class="w-8 h-8 text-gray-400" />
                        </div>
                    @endif

                    <!-- Info -->
                    <flux:heading size="sm" class="mb-2">{{ $product->name }}</flux:heading>

                    <flux:badge color="blue" class="mb-2 w-fit">
                        {{ $product->category->name }}
                    </flux:badge>

                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 flex-grow">
                        {{ \Str::limit($product->description, 80) }}
                    </p>

                    <!-- Precio y Stock -->
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-lg font-bold text-green-600">${{ number_format($product->price, 2) }}</span>
                        @if($product->stock > 0)
                            <flux:badge color="green">En stock</flux:badge>
                        @else
                            <flux:badge color="red">Sin stock</flux:badge>
                        @endif
                    </div>

                    <flux:button variant="primary" class="w-full" disabled>
                        Más info
                    </flux:button>
                </flux:card>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="mt-8">
            {{ $this->products->links() }}
        </div>
    @else
        <div class="text-center py-12" wire:loading.remove>
            <flux:icon name="inbox" class="w-16 h-16 mx-auto text-gray-400 mb-4" />
            <p class="text-gray-600 dark:text-gray-400 text-lg mb-2">No se encontraron productos</p>
            @if($search || $categorySlug || $minPrice || $maxPrice)
                <p class="text-gray-500 text-sm mb-4">Intenta ajustar los filtros</p>
                <flux:button wire:click="clearFilters" variant="primary">
                    Limpiar filtros
                </flux:button>
            @endif
        </div>
    @endif
</div>