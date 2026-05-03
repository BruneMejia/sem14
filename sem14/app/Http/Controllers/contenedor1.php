<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class contenedor1 extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /*
        Crear tres variables, 
        Una que guarde su nombre,
        otra que guarde su fecha de naciemiento,
        y una tercera que sea un arreglo con el nombre
        de sus comidas favoritas
        */


        // 1- La view que queremos ver
        // 2- La informacion que queremos mostrar

        $nombre = "Made Mejia";
        $fecha_nacimiento = "12-06-2007";
        $comidasFavoritas = ["Pizza", "Hamburguesa", "Ensalada"];
        return view('pagina', compact('nombre', 'fecha_nacimiento', 'comidasFavoritas'));
    }

    private $hambres = [['id' => 1, 'nombre' => 'Arroz con leche', 'precio' => '0.25' ],
        ['id' => 2, 'nombre' => 'Pupusas', 'precio' => '0.50' ],
        ['id' => 3, 'nombre' => 'Empanada', 'precio' => '0.35' ],
        ['id' => 4, 'nombre' => 'Poleada', 'precio' => '0.40' ],
        ['id' => 5, 'nombre' => 'Torrejas', 'precio' => '0.20' ]];

    public function catalogo(){
        $cereales = [['id' => 1, 'nombre' => 'zucaritas', 'precio' => '2.50'],
        ['id' => 2, 'nombre' => 'choco crispis', 'precio' => '2.70'],];
    
        $hambres = $this->hambres;

        return view('cereales', compact('cereales', 'hambres'));
        
    }

    public function hambre(){
        $hambre = $this->hambres;
        return view('hambre', compact('hambre'));
    }

    public function ver($id){
        $hambre = collect($this->hambres)->firstWhere('id', $id);
        return view('hambre', compact('hambre'));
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
        //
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
