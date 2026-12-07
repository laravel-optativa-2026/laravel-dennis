<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    //protected $table = 'app_notas'; En caso de nombre diferente.

    protected $fillable = ['title', 'description', 'done', 'deadline'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'done' => 'boolean',
        'deadline' => 'date',
    ];
    protected $guarded = ['id'];

    //protected $primaryKey = 'note_id'; En caso de que la clave primaria no se llame id.
}
