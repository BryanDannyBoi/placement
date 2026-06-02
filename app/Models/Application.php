<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'job_id',
        'status',
        'interview_date'
    ];

    /**
     * Student (User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Alias
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Job relation
     */
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    /**
     * Interview relation
     */
    public function interview()
    {
        return $this->hasOne(Interview::class, 'job_id', 'job_id');
    }
}