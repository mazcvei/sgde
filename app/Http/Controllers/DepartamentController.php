<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartamentRequest;
use App\Models\AuditLog;
use App\Models\Departament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DepartamentController extends Controller
{
    public function index()
    {
        $departaments = Departament::latest()->get()->toArray();
        return view('departaments.index', compact('departaments'));
    }

    public function create()
    {
        return view('departaments.edit');
    }

    public function edit(Departament $departament)
    {
        return view('departaments.edit', compact('departament'));
    }
    
    public function store(DepartamentRequest $request)
    {
        DB::beginTransaction();
        try {
            Departament::create([
                'name'    => $request->name,
                'description' => $request->description,
            ]);
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => \App\Enums\ActionType::CREATE_DEPARTAMENT,
                'entity_type' => \App\Enums\EntityType::DEPARTAMENT,
                'description' => "Departamento creado: {$request->name}"
            ]);
            DB::commit();
            return redirect()->route('departaments.index')->with('success', 'Departamento creado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('departaments.index')->with('error', 'Ha ocurrido un error.');
        }

    }


    public function update(DepartamentRequest $request, Departament $departament)
    {
        DB::beginTransaction();
        try {
            $departament->update([
                'name' => $request->name,
                'description' => $request->description,
            ]);
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => \App\Enums\ActionType::UPDATE_DEPARTAMENT,
                'entity_type' => \App\Enums\EntityType::DEPARTAMENT,
                'description' => "Departamento actualizado: {$request->name}"
            ]);
            DB::commit();
            return redirect()->route('departaments.index')->with('success', 'Departamento actualizado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('departaments.index')->with('error', 'Ha ocurrido un error.');
        }
    }

    public function destroy(Departament $departament)
    {
        if ($departament->delete()) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => \App\Enums\ActionType::DELETE_DEPARTAMENT,
                'entity_type' => \App\Enums\EntityType::DEPARTAMENT,
                'description' => "Departamento eliminado: {$departament->name}"
            ]);
            return response()->json(['message' => 'Departamento eliminado correctamente'], 201);
        } else {
            return response()->json(['message' => 'Ha ocurrido un error'], 409);
        }

    }
}
