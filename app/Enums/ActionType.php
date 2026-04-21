<?php

namespace App\Enums;

enum ActionType: string
{
    case CREATE_DOCUMENT = 'create_document';
    case UPDATE_DOCUMENT = 'update_document';
    case DELETE_DOCUMENT = 'delete_document';
    case VIEW_DOCUMENT = 'view_document';
    case VIEW_EMPLOYEE_DOCUMENTS = 'view_employee_documents';

    case CREATE_EMPLOYEE = 'create_employee';
    case UPDATE_EMPLOYEE = 'update_employee';
    case DELETE_EMPLOYEE = 'delete_employee';
    case VIEW_EMPLOYEE = 'view_employee';

    case CREATE_DEPARTAMENT = 'create_departament';
    case UPDATE_DEPARTAMENT = 'update_departament';
    case DELETE_DEPARTAMENT = 'delete_departament';
    case VIEW_DEPARTAMENT = 'view_departament';


    public function color(): string
    {
        return match ($this) {
            self::CREATE_DOCUMENT,
            self::CREATE_EMPLOYEE,
            self::CREATE_DEPARTAMENT => 'text-success',

            self::UPDATE_DOCUMENT,
            self::UPDATE_EMPLOYEE,
            self::UPDATE_DEPARTAMENT => 'text-primary',

            self::DELETE_DOCUMENT,
            self::DELETE_EMPLOYEE,
            self::DELETE_DEPARTAMENT => 'text-danger',

            self::VIEW_DOCUMENT,
            self::VIEW_EMPLOYEE,
            self::VIEW_DEPARTAMENT,
            self::VIEW_EMPLOYEE_DOCUMENTS => 'text-warning',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::CREATE_DOCUMENT => 'Documento creado',
            self::UPDATE_DOCUMENT => 'Documento actualizado',
            self::DELETE_DOCUMENT => 'Documento eliminado',
            self::VIEW_DOCUMENT => 'Documento visualizado',

            self::CREATE_EMPLOYEE => 'Empleado creado',
            self::UPDATE_EMPLOYEE => 'Empleado actualizado',
            self::DELETE_EMPLOYEE => 'Empleado eliminado',
            self::VIEW_EMPLOYEE => 'Empleado visualizado',
            self::VIEW_EMPLOYEE_DOCUMENTS => 'Documentos del empleado visualizados',

            self::CREATE_DEPARTAMENT => 'Departamento creado',
            self::UPDATE_DEPARTAMENT => 'Departamento actualizado',
            self::DELETE_DEPARTAMENT => 'Departamento eliminado',
            self::VIEW_DEPARTAMENT => 'Departamento visualizado',
        };
    }

    public function entityLabel(): string
    {
        return match ($this) {
            self::CREATE_DOCUMENT,
            self::UPDATE_DOCUMENT,
            self::DELETE_DOCUMENT,
            self::VIEW_DOCUMENT => 'Documento',

            self::CREATE_EMPLOYEE,
            self::UPDATE_EMPLOYEE,
            self::DELETE_EMPLOYEE,
            self::VIEW_EMPLOYEE,
            self::VIEW_EMPLOYEE_DOCUMENTS => 'Empleado',

            self::CREATE_DEPARTAMENT,
            self::UPDATE_DEPARTAMENT,
            self::DELETE_DEPARTAMENT,
            self::VIEW_DEPARTAMENT => 'Departamento',
        };
    }

    public function sentence(?string $name = null): string
    {
        return match ($this) {
            self::CREATE_DOCUMENT => "Documento creado: {$name}",
            self::UPDATE_DOCUMENT => "Documento actualizado: {$name}",
            self::DELETE_DOCUMENT => "Documento eliminado: {$name}",
            self::VIEW_DOCUMENT => "Documento visualizado: {$name}",

            self::CREATE_EMPLOYEE => "Empleado creado: {$name}",
            self::UPDATE_EMPLOYEE => "Empleado actualizado: {$name}",
            self::DELETE_EMPLOYEE => "Empleado eliminado: {$name}",
            self::VIEW_EMPLOYEE => "Empleado visualizado: {$name}",
            self::VIEW_EMPLOYEE_DOCUMENTS => "Documentos del empleado visualizados: {$name}",

            self::CREATE_DEPARTAMENT => "Departamento creado: {$name}",
            self::UPDATE_DEPARTAMENT => "Departamento actualizado: {$name}",
            self::DELETE_DEPARTAMENT => "Departamento eliminado: {$name}",
            self::VIEW_DEPARTAMENT => "Departamento visualizado: {$name}",
        };
    }
}