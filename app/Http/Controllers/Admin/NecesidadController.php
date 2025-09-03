<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Necesidad;
use Illuminate\Http\Request;
use App\Http\Requests\StoreNecesidadRequest;
use Illuminate\Database\QueryException;
use App\Http\Requests\UpdateNecesidadRequest;


class NecesidadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $necesidades = Necesidad::orderBy('id','desc')->paginate(10);
        return view('admin.necesidad.index', compact('necesidades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.necesidad.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNecesidadRequest $request)
    {
        //
        Necesidad::create($request->validated());
        return redirect()
            ->route('admin.necesidades.index')
            ->with('ok','Necesidad creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Necesidad $necesidad)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Necesidad $necesidad)
    {
        //
        return view('admin.necesidad.edit', compact('necesidad'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNecesidadRequest $request, Necesidad $necesidad)
    {
        //
        $necesidad->update($request->validated());
        return redirect()
            ->route('admin.necesidades.index')
            ->with('ok','Necesidad actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Necesidad $necesidad)
    {
        //
        try {
            $necesidad->delete();
            return redirect()
                ->route('admin.necesidades.index')
                ->with('ok','Necesidad eliminada.');
        } catch (QueryException $e) {
            // Si está referenciada en reporte_necesidad u otra FK
            return redirect()
                ->route('admin.necesidades.index')
                ->with('error','No se puede eliminar: la necesidad está relacionada con otros registros.');
        }
    }
}
