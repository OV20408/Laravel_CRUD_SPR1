<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Capacitacion;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCapacitacionRequest;
use App\Http\Requests\UpdateCapacitacionRequest;
use Illuminate\Database\QueryException;


class CapacitacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $capacitaciones = Capacitacion::orderBy('id', 'desc')->paginate(10);
        return view('admin.capacitacion.index', compact('capacitaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.capacitacion.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCapacitacionRequest $request)
    {
        //
        Capacitacion::create($request->validated());
        return redirect()
            ->route('admin.capacitaciones.index')
            ->with('ok', 'Capacitación creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Capacitacion $capacitacion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Capacitacion $capacitacion)
    {
        //
        return view('admin.capacitacion.edit', compact('capacitacion'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCapacitacionRequest $request, Capacitacion $capacitacion)
    {
        //
        $capacitacion->update($request->validated());
        return redirect()
            ->route('admin.capacitaciones.index')
            ->with('ok', 'Capacitación actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Capacitacion $capacitacion)
    {
        //
        try {
            $capacitacion->delete();
            return redirect()
                ->route('admin.capacitaciones.index')
                ->with('ok', 'Capacitación eliminada.');
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.capacitaciones.index')
                ->with('error', 'No se puede eliminar: está relacionada con otros registros.');
        }
    }
}
