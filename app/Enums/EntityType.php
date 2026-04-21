<?php

namespace App\Enums;

enum EntityType: string
{
    case DOCUMENT = 'document';
    case EMPLOYEE = 'employee';

    case DEPARTAMENT = 'departament';

    public function label(): string
    {
        return match ($this) {
            self::DOCUMENT => 'Documento',
            self::EMPLOYEE => 'Empleado',
            self::DEPARTAMENT => 'Departamento',
        };
    }
}