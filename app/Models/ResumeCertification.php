<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResumeCertification extends Model
{
    protected $fillable = [

    'resume_id',
    'certificate_name',
    'certificate_file'

];

    public function resume()
    {
        return $this->belongsTo(Resume::class);
    }
}