<?php

namespace App\Http\Controllers;

use App\Models\CashOut;
use Illuminate\Http\Request;

class CashOutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cashOuts = CashOut::with('user')->latest()->get();
        return response()->json($cashOuts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'date' => 'required|date',
            'amount' => 'required|numeric',
            'proof' => 'nullable|string|max:255',
            'user_id' => 'required|exists:users,id',
        ]);

        $cashOut = CashOut::create($validated);
        return response()->json($cashOut->load('user'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(CashOut $cashOut)
    {
        return response()->json($cashOut->load('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CashOut $cashOut)
    {
        $validated = $request->validate([
            'description' => 'sometimes|string|max:255',
            'category' => 'sometimes|string|max:100',
            'date' => 'sometimes|date',
            'amount' => 'sometimes|numeric',
            'proof' => 'nullable|string|max:255',
            'user_id' => 'sometimes|exists:users,id',
        ]);

        $cashOut->update($validated);
        return response()->json($cashOut->load('user'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CashOut $cashOut)
    {
        $cashOut->delete();
        return response()->json(['message' => 'Cash out deleted successfully']);
    }
}
