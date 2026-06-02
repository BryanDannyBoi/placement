<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewFeedback extends Model
{
    protected $fillable = [
        'interview_id',
        'company_name',
        'job_title',
        'rating',
        'feedback'
    ];

    public function interview()
    {
        return $this->belongsTo(Interview::class);
    }
}