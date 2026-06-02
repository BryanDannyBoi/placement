<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // ⭐ IMPORTANT
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // =========================
    // STUDENT PROFILE RELATION
    // =========================
    public function studentProfile()
    {
        return $this->hasOne(\App\Models\StudentProfile::class);
    }

    // =========================
    // APPLICATIONS RELATION
    // =========================
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    // =========================
    // SAVED JOBS RELATION
    // =========================
    public function savedJobs()
    {
        return $this->belongsToMany(Job::class, 'saved_jobs')
                    ->withTimestamps();
    }

    public function resumes()
{
    return $this->hasMany(Resume::class);
}
}