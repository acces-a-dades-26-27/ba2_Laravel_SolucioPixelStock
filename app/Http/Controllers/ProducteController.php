<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    public function create()
    {
        return view('productes.create',[
            'plataformes'=>Plataforma::cases(),
            'categories'=>Categoria::all(),
        ]);
    }

    public function store(Request $request)
    {
        // conversions prèvies
        $request->merge(['sku'=>strtoupper($request->input('sku',''))]);
        $prefix = substr($request->input('plataforma',''),0,3);

        $validated = $request->validate([
            // Seria vàlid fer simplement 'regex:/^[A-Z0-9]{2,7}-\d{4,8}$/'
            'sku'=>['required','unique:productes,sku','max:12',
                'regex:/^'.preg_quote($prefix,'/').'-\d{4,8}$/'],
            'nom'=> 'required|max:100',
            'plataforma'=>['required',Rule::enum(Plataforma::class)],
            'preu_venda' => 'required|numeric|min:0.01',
            'categoria_id'=>'required|exists:categories,id',
        ]);
        Producte::create($validated);
        return redirect()->route('productes.index')->with('success','Producte creat');

    }
}
