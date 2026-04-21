<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\ActionType;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class AuditLogSeeder extends Seeder
{
   public function run(): void
    {
        $actions = ActionType::cases();

        // Simulamos algunos nombres reales
        $names = [
            'Contrato.pdf',
            'Juan Pérez',
            'Informe anual.docx',
            'Ana López',
            'Documento interno',
            'Carlos García',
            'Nomina Enero',
            'Proyecto X',
        ];

        for ($i = 0; $i < 30; $i++) {

            /** @var ActionType $action */
            $action = $actions[array_rand($actions)];

            DB::table('audit_logs')->insert([
                'user_id' => rand(1, 3), // ajusta según tus usuarios reales
                'action' => $action->value,
                'entity_type' => $this->resolveEntityType($action),
                'description' => $action->sentence($names[array_rand($names)]),
                'created_at' => Carbon::now()->subMinutes(rand(1, 10000)),
            ]);
        }
    }

    private function resolveEntityType(ActionType $action): string
    {
        return str_contains($action->value, 'document')
            ? 'document'
            : 'employee';
    }
}
