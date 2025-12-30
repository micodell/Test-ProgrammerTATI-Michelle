<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Province;

class ProvinceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Province::all());
    }

    public function indexDetailed($id)
    {
        $province = Province::findOrFail($id);
        return response()->json($province);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id'   => 'required|integer|unique:provinces,id',
            'name' => 'required|string'
        ]);

        $province = Province::create([
            'id'   => $request->id,
            'name' => $request->name
        ]);

        return response()->json($province, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $province = Province::findOrFail($id);
        $province->update($request->only('name'));
        return response()->json($province);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Province::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
