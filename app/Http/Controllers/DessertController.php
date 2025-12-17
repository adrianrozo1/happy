<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DessertController extends Controller
{
   public function index()
    {
    $desserts = Dessert::all();
    return view('dashboard', compact('desserts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'imagen' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('images', 'public');
        }

        Dessert::create($data);
        return redirect()->back()->with('success', 'Postre agregado');
    }

    public function update(Request $request, Dessert $dessert)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'imagen' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('imagen')) {
            if ($dessert->imagen) {
                Storage::disk('public')->delete($dessert->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('images', 'public');
        }

        $dessert->update($data);
        return redirect()->back()->with('success', 'Postre actualizado');
    }

    public function destroy(Dessert $dessert)
    {
        if ($dessert->imagen) {
            Storage::disk('public')->delete($dessert->imagen);
        }

        $dessert->delete();
        return redirect()->back()->with('success', 'Postre eliminado');
    }
}