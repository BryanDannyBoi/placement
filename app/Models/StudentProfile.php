<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $fillable = [

        'user_id',
        'register_no',
        'department',
        'cgpa',
        'skills',
        'phone',

        // NEW
        'profile_photo',

        'resume',
        'tenth_marksheet',
        'twelfth_marksheet',
        'certifications',

        'certificate_status',
        'verification_remark',
        'verified_at',

    ];

    protected $casts = [

        'certifications'      => 'array',
        'certificate_status'  => 'array',
        'verified_at'         => 'datetime',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}