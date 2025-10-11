<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = auth()->user();
        $equipos = $user->getAllEquipos();
        
        // Calcular estadísticas
        $totalEquipos = $equipos->count();
        $totalJugadores = $equipos->sum(function($equipo) {
            return $equipo->jugadores()->count();
        });
        $totalPlantillas = $equipos->sum(function($equipo) {
            return $equipo->plantillas()->count();
        });
        $totalPlantillasActivas = $equipos->sum(function($equipo) {
            return $equipo->plantillas()->where('activa', true)->count();
        });
        
        return view('home', compact(
            'equipos',
            'totalEquipos',
            'totalJugadores',
            'totalPlantillas',
            'totalPlantillasActivas'
        ));
    }
}
