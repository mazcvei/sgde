<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartamentUser extends Model
{
    protected $fillable = ['departament_id', 'user_id'];
    protected $table = 'departament_users'; 

    public function departament()
    {
        return $this->belongsTo(Departament::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
