<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();
        
                
            $table->string('description')->nullable();

            $table->enum('action', [
                'create_document',
                'update_document',
                'delete_document',
                'view_document',
                'create_employee',
                'update_employee',
                'delete_employee',
                'view_employee',
                'view_employee_documents',
                'create_departament',
                'update_departament',
                'delete_departament',
                'view_departament',
            ]);
            $table->enum('entity_type', [
                'document',
                'employee',
                'departament',
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
