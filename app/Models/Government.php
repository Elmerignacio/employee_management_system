<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Government extends Model
{
    protected $primaryKey = 'government_id';

    protected $fillable = [
        'sss_number',
        'philhealth_number',
        'tin_number',
        'pag_ibig_number',
        'atm_number',
    ];

    public function employee()
    {
        return $this->hasOne(Employee::class, 'government_id', 'government_id');
    }
}
