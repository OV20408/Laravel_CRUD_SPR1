<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Universidad;
use App\Models\Necesidad;
use App\Models\Capacitacion;
use App\Models\Rol;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index(){
        $counts = [
            'universidades' => Universidad::count(),
            'necesidades'   => Necesidad::count(),
            'capacitaciones'=> Capacitacion::count(),
            'roles'         => Rol::count(),
            // 'cursos'      => Curso::count(),
        ];

        $ultimasUniversidades = Universidad::orderBy('id','desc')->limit(5)->get();
        $ultimasNecesidades   = Necesidad::orderBy('id','desc')->limit(5)->get();

        // Para el gráfico (ejemplo: top 5 capacitaciones por ID descendente)
/*         $capacitaciones = Capacitacion::orderBy('id','desc')->limit(5)->get(['nombre']);
        $labels = $capacitaciones->pluck('nombre');
        $data   = $capacitaciones->map(fn($c): int => rand(1,10)); // demo: números aleatorios
 */

        return view('admin.dashboard', compact('counts','ultimasUniversidades','ultimasNecesidades'));

    }
}
