<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $primaryKey = 'designation_id';

    protected $fillable = [
        'designation',
        'description',
        'status',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'designation_id', 'designation_id');
    }
}
