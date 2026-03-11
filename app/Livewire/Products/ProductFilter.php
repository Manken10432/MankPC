<?php

namespace App\Livewire\Products;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;

class ProductFilter extends Component
{
    // Propiedades públicas = Variables reactivas
    public $search = '';
    public $categoryId = '';
    public $minPrice = 0;
    public $maxPrice = 10000;

    /**
     * Este método se ejecuta cada vez que cambia una propiedad pública
     * Es como un "proc" que se activa automáticamente
     */
    public function render()
    {
        // Query builder = Encadenar habilidades
        $products = Product::query()
            ->with('category') // Eager loading (evita N+1)
            ->where('is_active', true)
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->when($this->categoryId, function ($query) {
                $query->where('category_id', $this->categoryId);
            })
            ->whereBetween('price', [$this->minPrice, $this->maxPrice])
            ->orderBy('name')
            ->get();

        // Obtener categorías para el filtro
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('livewire.products.product-filter', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    /**
     * Método para resetear filtros (como limpiar buffs/debuffs)
     */
    public function resetFilters()
    {
        $this->search = '';
        $this->categoryId = '';
        $this->minPrice = 0;
        $this->maxPrice = 10000;
    }
}
