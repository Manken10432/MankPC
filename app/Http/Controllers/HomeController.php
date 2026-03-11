<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Obtener 3 servicios activos
        $services = Service::where('is_active', true)
            ->orderBy('display_order')
            ->take(3)
            ->get();

        // Obtener 6 productos destacados
        $products = Product::with('category')
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(6)
            ->get();

        return view('home', compact('services', 'products'));
    }
}
