<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResumeExperience extends Model
{
    protected $fillable = [

        'resume_id',
        'company',
        'role',
        'start_date',
        'end_date',
        'description',

    ];

    public function resume()
    {
        return $this->belongsTo(Resume::class);
    }
}