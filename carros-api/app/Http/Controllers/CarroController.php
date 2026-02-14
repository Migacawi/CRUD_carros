<?php

namespace App\Http\Controllers;

use App\Models\Carro;
use Illuminate\Http\Request;

class CarroController extends Controller
{
    public function index()
    {
        return Carro::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'anio' => 'required|integer|min:1900|max:2026',
            'precio' => 'required|numeric|min:0'
        ]);

        return Carro::create($validated);
    }

    public function show($id)
    {
        return Carro::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $carro = Carro::findOrFail($id);

        $validated = $request->validate([
            'marca' => 'sometimes|string|max:255',
            'modelo' => 'sometimes|string|max:255',
            'anio' => 'sometimes|integer|min:1900|max:2026',
            'precio' => 'sometimes|numeric|min:0'
        ]);

        $carro->update($validated);

        return $carro;
    }

    public function destroy($id)
    {
        $carro = Carro::findOrFail($id);
        $carro->delete();

        return response()->json(['message' => 'Carro eliminado']);
    }
}

