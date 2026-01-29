<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $catalogs = Catalog::latest()->get();
        return response()->json($catalogs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric',
            'image' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:aktif,nonaktif',
        ]);

        $catalog = Catalog::create($validated);
        return response()->json($catalog, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Catalog $catalog)
    {
        return response()->json($catalog);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Catalog $catalog)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:100',
            'price' => 'sometimes|numeric',
            'image' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:aktif,nonaktif',
        ]);

        $catalog->update($validated);
        return response()->json($catalog);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Catalog $catalog)
    {
        $catalog->delete();
        return response()->json(['message' => 'Catalog deleted successfully']);
    }
}
