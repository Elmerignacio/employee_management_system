<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $primaryKey = 'employee_id';

    protected $fillable = [
        'employee_code',
        'department_id',
        'designation_id',
        'government_id',
        'social_media_id',
        'profile_picture',
        'first_name',
        'last_name',
        'middle_name',
        'nick_name',
        'age',
        'gender',
        'email_address',
        'provincial_address',
        'zip_code',
        'contact_number',
        'birth_date',
        'birth_place',
        'educational_attainment',
        'course',
        'hired_date',
        'regulation_date',
        'resign_date',
        'employee_status',
        'salary_rate_daily',
    ];

    protected $casts = [
        'birth_date'      => 'date',
        'hired_date'      => 'date',
        'regulation_date' => 'date',
        'resign_date'     => 'date',
        'salary_rate_daily' => 'decimal:2',
    ];

    public static function generateCode(): string
    {
        $prefix = 'MRWSC';
        $last   = static::orderByDesc('employee_id')->value('employee_code');
        $next   = 1;
        if ($last && preg_match('/-(\d+)$/', $last, $m)) {
            $next = (int) $m[1] + 1;
        }
        return $prefix . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id', 'designation_id');
    }

    public function government()
    {
        return $this->belongsTo(Government::class, 'government_id', 'government_id');
    }

    public function socialMedia()
    {
        return $this->belongsTo(SocialMedia::class, 'social_media_id', 'social_media_id');
    }
}
