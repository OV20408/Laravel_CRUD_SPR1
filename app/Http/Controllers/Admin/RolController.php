<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use Illuminate\Http\Request;
use App\Http\Requests\StoreRolRequest;  
use App\Http\Requests\UpdateRolRequest;  
use Illuminate\Database\QueryException;


class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $roles = Rol::orderBy('id','desc')->paginate(10);
        return view('admin.rol.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.rol.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRolRequest $request)
    {
        //
        Rol::create($request->validated());
        return redirect()->route('admin.roles.index')->with('ok','Rol creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rol $rol)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rol $rol)
    {
        return view('admin.rol.edit', compact('rol'));
    }   

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRolRequest $request, Rol $rol)
    {
        //
        $rol->update($request->validated());
        return redirect()->route('admin.roles.index')->with('ok','Rol actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rol $rol)
    {
        //
        $rol->delete();
        return redirect()->route('admin.roles.index')->with('ok','Rol eliminado.');
    }
}
