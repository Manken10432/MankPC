<?php

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public string $search = '';
    public string $categoryFilter = '';
    public string $statusFilter = '';
    public string $successMessage = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function categories()
    {
        return Category::orderBy('name')->get();
    }

    #[Computed]
    public function products()
    {
        return Product::with('category')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('description', 'like', "%{$this->search}%");
                });
            })
            ->when($this->categoryFilter, function ($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('is_active', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);
    }

    public function toggleStatus(int $productId): void
    {
        $product = Product::findOrFail($productId);
        $product->update(['is_active' => !$product->is_active]);

        $this->successMessage = 'Estado actualizado correctamente';

        // Limpiar el mensaje después de 3 segundos
        $this->dispatch('clear-message');
    }

    #[On('product-deleted')]
    public function refreshList(): void
    {
        $this->resetPage();
    }
};
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <flux:heading size="lg">Gestión de Productos</flux:heading>
            <flux:text>Administra el catálogo de productos</flux:text>
        </div>
        <flux:button href="{{ route('admin.products.create') }}" variant="primary" icon="plus">
            Nuevo Producto
        </flux:button>
    </div>

    <!-- Filtros -->
    <flux:card>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Búsqueda -->
            <flux:field>
                <flux:label>Buscar</flux:label>
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    type="text"
                    placeholder="Nombre o descripción..."
                    icon="magnifying-glass"
                />
            </flux:field>

            <!-- Filtro por categoría -->
            <flux:field>
                <flux:label>Categoría</flux:label>
                <flux:select wire:model.live="categoryFilter">
                    <option value="">Todas las categorías</option>
                    @foreach($this->categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </flux:select>
            </flux:field>

            <!-- Filtro por estado -->
            <flux:field>
                <flux:label>Estado</flux:label>
                <flux:select wire:model.live="statusFilter">
                    <option value="">Todos</option>
                    <option value="1">Activos</option>
                    <option value="0">Inactivos</option>
                </flux:select>
            </flux:field>
        </div>
    </flux:card>

    <!-- Mensaje de éxito -->
    @if($successMessage)
        <flux:callout variant="success" icon="check-circle">
            {{ $successMessage }}
        </flux:callout>
    @endif

    <!-- Tabla de productos -->
    <flux:card>
        <div wire:loading class="mb-4">
            <flux:callout icon="arrow-path" variant="info">
                Cargando productos...
            </flux:callout>
        </div>

        @if($this->products->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-zinc-200 dark:border-zinc-700">
                            <th class="px-4 py-3 text-left text-sm font-semibold">Imagen</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold">Nombre</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold">Categoría</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold">Precio</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold">Stock</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold">Estado</th>
                            <th class="px-4 py-3 text-right text-sm font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($this->products as $product)
                            <tr wire:key="product-{{ $product->id }}" class="border-b border-zinc-100 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <!-- Imagen -->
                                <td class="px-4 py-3">
                                    @if($product->image)
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-12 h-12 object-cover rounded">
                                    @else
                                        <div class="w-12 h-12 bg-zinc-200 dark:bg-zinc-700 rounded flex items-center justify-center">
                                            <flux:icon name="photo" class="w-6 h-6 text-zinc-400" />
                                        </div>
                                    @endif
                                </td>

                                <!-- Nombre -->
                                <td class="px-4 py-3">
                                    <div class="font-medium">{{ $product->name }}</div>
                                    <div class="text-sm text-zinc-500">{{ Str::limit($product->description, 50) }}</div>
                                </td>

                                <!-- Categoría -->
                                <td class="px-4 py-3">
                                    <flux:badge color="blue">{{ $product->category->name }}</flux:badge>
                                </td>

                                <!-- Precio -->
                                <td class="px-4 py-3 font-semibold text-green-600">
                                    ${{ number_format($product->price, 2) }}
                                </td>

                                <!-- Stock -->
                                <td class="px-4 py-3">
                                    @if($product->stock > 10)
                                        <flux:badge color="green">{{ $product->stock }}</flux:badge>
                                    @elseif($product->stock > 0)
                                        <flux:badge color="yellow">{{ $product->stock }}</flux:badge>
                                    @else
                                        <flux:badge color="red">Agotado</flux:badge>
                                    @endif
                                </td>

                                <!-- Estado -->
                                <td class="px-4 py-3">
                                    <button
                                        wire:click="toggleStatus({{ $product->id }})"
                                        type="button"
                                        class="cursor-pointer hover:opacity-80 transition"
                                        wire:loading.attr="disabled"
                                    >
                                        @if($product->is_active)
                                            <flux:badge color="green">Activo</flux:badge>
                                        @else
                                            <flux:badge color="zinc">Inactivo</flux:badge>
                                        @endif
                                    </button>
                                </td>

                                <!-- Acciones -->
                                <td class="px-4 py-3 text-right">
                                    <div class="flex gap-2 justify-end">
                                        <flux:button
                                            href="{{ route('admin.products.edit', $product) }}"
                                            variant="ghost"
                                            size="sm"
                                            icon="pencil"
                                        >
                                            Editar
                                        </flux:button>
                                        <flux:button
                                            wire:click="$dispatch('confirm-delete', { id: {{ $product->id }}, name: '{{ $product->name }}' })"
                                            variant="danger"
                                            size="sm"
                                            icon="trash"
                                        >
                                            Eliminar
                                        </flux:button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="mt-4">
                {{ $this->products->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <flux:icon name="inbox" class="w-16 h-16 mx-auto text-zinc-400 mb-4" />
                <flux:heading size="lg" class="mb-2">No hay productos</flux:heading>
                <flux:text>
                    @if($search || $categoryFilter || $statusFilter !== '')
                        No se encontraron productos con los filtros aplicados.
                    @else
                        Comienza creando tu primer producto.
                    @endif
                </flux:text>
                <flux:button href="{{ route('admin.products.create') }}" variant="primary" class="mt-4">
                    Crear Producto
                </flux:button>
            </div>
        @endif
    </flux:card>
</div>

<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('clear-message', () => {
            setTimeout(() => {
                @this.set('successMessage', '');
            }, 3000);
        });
    });
</script>