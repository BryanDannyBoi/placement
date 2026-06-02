<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    protected $fillable = [
    'job_id',
    'company_name',
    'job_title',
    'interview_date',
    'interview_time',
    'mode',
    'location',
    'notes',
    'feedback',
    'rating'
];
    public function job()
{
    return $this->belongsTo(Job::class);
}
}
