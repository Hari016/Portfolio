<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'education';

    protected $fillable = [
        'degree',
        'institution',
        'board_university',
        'status',
        'gpa',
        'completion_year',
        'highlight',
        'description',
        'sort_order',
    ];
}
