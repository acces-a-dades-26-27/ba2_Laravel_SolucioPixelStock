<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Producte;
use Illuminate\Http\Request;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::with('categoria')->where('plataforma', $plataforma)->orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes', 'plataforma'));
    }
}
