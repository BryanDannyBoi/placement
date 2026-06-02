<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResumeEducation extends Model
{
    protected $table = 'resume_educations';

    protected $fillable = [
        'resume_id',
        'institution_name',
        'degree',
        'field_of_study',
        'grade',
        'start_year',
        'end_year',
        'description'
    ];
}