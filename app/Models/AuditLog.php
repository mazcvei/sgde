<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Enums\ActionType;
use App\Enums\EntityType;
class AuditLog extends Model
{
    use HasFactory;

    protected $table = 'audit_logs';    

    protected $fillable = ['user_id', 'action', 'entity_type', 'description', 'timestamp'];


    protected $casts = [
        'action' => ActionType::class,
        'entity_type' => EntityType::class,
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
