<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $table = 'submissions';
    protected $fillable = [
        'user_id',
        'category_id',
        'description',
        'notes',
        'status',
    ];

    function user()
    {
        return $this->belongsTo(User::class);
    }

    function category()
    {
        return $this->belongsTo(SubmissionCategory::class, 'category_id');
    }
}
