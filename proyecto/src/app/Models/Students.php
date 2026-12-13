<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Students extends Model
{
    //
    protected $table = 'students';
    protected $primaryKey = 'stu_id';
    public $incrementing = false;
    protected $keyType = 'int';
    protected $fillable = ['stu_id', 'stu_firstname', 'stu_lastname', 'stu_birth_date', 'stu_enrollment_date', 'average_grade'];
}
