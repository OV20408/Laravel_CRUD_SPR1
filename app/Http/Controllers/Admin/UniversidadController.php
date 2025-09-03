<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Universidad;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUniversidadRequest;
use App\Http\Requests\UpdateUniversidadRequest;
use Illuminate\Database\QueryException;


class UniversidadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $universidades = Universidad::orderBy('id','desc')->paginate(10);
        return view('admin.universidad.index', compact('universidades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.universidad.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUniversidadRequest $request)
    {
        //
        Universidad::create($request->validated());
        return redirect()->route('admin.universidades.index')->with('ok','Universidad creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Universidad $universidad)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Universidad $universidad)
    {
        //
        return view('admin.universidad.edit', compact('universidad'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUniversidadRequest $request, Universidad $universidad)
    {
        //
        $universidad->update($request->validated());
        return redirect()->route('admin.universidades.index')->with('ok','Universidad actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Universidad $universidad)
    {
        //
        $universidad->delete();
        return redirect()->route('admin.universidades.index')->with('ok','Universidad eliminada.');
    }
}
