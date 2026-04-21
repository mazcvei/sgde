<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = User::whereHas('role', function($query) {
            $query->where('name', 'Empleado');
        })->with('departaments')->latest()->get()->toArray();
        return view('employees.index', compact('employees'));
    }

   
    public function create()
    {
        $departaments = \App\Models\Departament::all();
        return view('employees.edit', compact('departaments'));
    }

    public function store(EmployeeRequest $request)
    {
        $employee = User::create([
            'name' => $request->name,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'dni' => $request->dni,
            'password' => Hash::make($request->password),
            'role_id' => \App\Models\Role::where('name', 'Empleado')->first()->id
        ]);

        $employee->departaments()->attach($request->departament_id);
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => \App\Enums\ActionType::CREATE_EMPLOYEE,
            'entity_type' => \App\Enums\EntityType::EMPLOYEE,
            'description' => "Empleado creado: {$employee->name} {$employee->lastname}"
        ]);

        return redirect()->route('employees.index')->with('success', 'Empleado creado correctamente');
    }

    public function employeeDocuments(User $employee)
    {
        $documents = $employee->documents()->with('category')->latest()->get();
        return view('employees.documents', compact('employee', 'documents'));
    }

    /**
     * Display the specified resource.
     */
    public function show(User $employee)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => \App\Enums\ActionType::VIEW_EMPLOYEE,
            'entity_type' => \App\Enums\EntityType::EMPLOYEE,
            'description' => "Empleado visualizado: {$employee->name} {$employee->lastname}"
        ]);
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $employee)
    {
        $departaments = \App\Models\Departament::all();
        return view('employees.edit', compact('employee', 'departaments'));
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployeeRequest $request, User $employee)
    {
        $employee->update([
            'name' => $request->name,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'dni' => $request->dni,
        ]);

        if ($request->password) {
            $employee->update([
                'password' => Hash::make($request->password),
            ]);
        }
        $employee->departaments()->sync($request->departament_id);
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => \App\Enums\ActionType::UPDATE_EMPLOYEE,
            'entity_type' => \App\Enums\EntityType::EMPLOYEE,
            'description' => "Empleado actualizado: {$employee->name} {$employee->lastname}"
        ]);

        return redirect()->route('employees.index')->with('success', 'Empleado actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $employee)
    {
        if ($employee->delete()) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => \App\Enums\ActionType::DELETE_EMPLOYEE,
                'entity_type' => \App\Enums\EntityType::EMPLOYEE,
                'description' => "Empleado eliminado: {$employee->name} {$employee->lastname}"
            ]);
            return response()->json(['message' => 'Empleado eliminado correctamente'], 201);
        } else {
            return response()->json(['message' => 'Ha ocurrido un error'], 409);
        }
    }
}
