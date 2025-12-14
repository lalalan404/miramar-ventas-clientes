<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();
        return response()->json($clientes);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'nombre' => 'required',
            'apellido' => 'required',
            'dni' => 'required|unique:clientes',
            'email' => 'required|email|unique:clientes',
        ]);

        $cliente = Cliente::create($request->all());
        return response()->json($cliente, Response::HTTP_CREATED);
    }

    public function show($id)
    {
        $cliente = Cliente::findOrFail($id);
        return response()->json($cliente);
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        $this->validate($request, [
            'dni' => 'unique:clientes,dni,' . $id,
            'email' => 'email|unique:clientes,email,' . $id,
        ]);

        $cliente->fill($request->all());
        $cliente->save();

        return response()->json($cliente, Response::HTTP_OK);
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();
        
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}