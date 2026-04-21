<?php

namespace App\Enums;

enum RoleEnum: string
{
    case ADMIN = 'Administrador';
    case EMPLOYEE = 'Empleado';

   
    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Administrador',
            self::EMPLOYEE => 'Empleado',
        };
    }

  
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}