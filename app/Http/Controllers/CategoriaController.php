<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categories = Categoria::withCount('productes')->orderBy('nom')->get();

        return view('categories.index', compact('categories'));
    }
}
