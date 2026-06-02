<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    protected $fillable = [

        'user_id',
        'title',
        'template',

        'full_name',
        'email',
        'phone',
        'address',

        'profile_photo',

        'linkedin',
        'github',
        'portfolio',

        'objective',

        'template_id',

    ];

    // ================= USER =================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ================= EDUCATIONS =================

    public function educations()
    {
        return $this->hasMany(ResumeEducation::class);
    }

    // ================= EXPERIENCES =================

    public function experiences()
    {
        return $this->hasMany(ResumeExperience::class);
    }

    // ================= SKILLS =================

    public function skills()
    {
        return $this->hasMany(ResumeSkill::class);
    }

    // ================= CERTIFICATIONS =================

    public function certifications()
    {
        return $this->hasMany(ResumeCertification::class);
    }

    public function template()
{
    return $this->belongsTo(ResumeTemplate::class);
}
}