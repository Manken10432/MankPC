<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Inquiry::query()->orderBy('created_at', 'desc');

        // Filtrar por estado si se especifica
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $inquiries = $query->paginate(15);

        // Contar por estado para las estadísticas
        $stats = [
            'total' => Inquiry::count(),
            'pending' => Inquiry::where('status', 'pending')->count(),
            'responded' => Inquiry::where('status', 'responded')->count(),
        ];

        return view('admin.inquiries.index', compact('inquiries', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     * No se usa - las consultas se crean desde el formulario público
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     * No se usa - las consultas se crean desde el formulario público
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(Inquiry $inquiry)
    {
        return view('admin.inquiries.show', compact('inquiry'));
    }

    /**
     * Show the form for editing the specified resource.
     * No se usa - solo cambiamos el estado, no editamos el contenido
     */
    public function edit(Inquiry $inquiry)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     * Solo permite cambiar el estado
     */
    public function update(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'status' => 'required|in:pending,responded',
        ]);

        $inquiry->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->back()
            ->with('success', '¡Estado de la consulta actualizado!');
    }

    /**
     * Remove the specified resource from storage.
     * No permitimos eliminar consultas por seguridad/auditoría
     */
    public function destroy(Inquiry $inquiry)
    {
        abort(403, 'No se permite eliminar consultas.');
    }
}
