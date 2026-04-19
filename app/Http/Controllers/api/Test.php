<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Universe;

class Test extends Controller
{
    public function index()
    {
        $universes = Universe::all();
        return response()->json([
            'test' => 'prueba',
            'message' => 'Hola desde el controlador Test',
            'universes' => $universes
        ]);
    }

    public function getUniverse(string $id)
    {
        //$universe = Universe::where('id', $id)->first();
        $universe = Universe::find($id);
        
        if ($universe) {
            
        return response()->json([
            'status' => true,
            'message' => 'Universo retrieved successfull',
            'universe' => $universe
        ]);

        } else {
            return response()->json([
                'status' => false,
                'message' => 'Universe not found',
            ]);
        }
    }

    public function createUniverse(Request $request)
    {
        $universe = Universe::create([
            'universe' => $request->universe,
            'company' => $request->company,
            'age' => $request->age,
            'new_column' => $request->new_column,
        ]);
        
        return response()->json([
            'status' => true,
            'message' => 'Universe created successfully',
            'universe' => $universe
        ]);
    }
}