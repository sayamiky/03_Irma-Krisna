<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionCategory extends Model
{
    protected $table = 'submission_categories';
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    function submissions()
    {
        return $this->hasMany(Submission::class, 'category_id');
    }
}
