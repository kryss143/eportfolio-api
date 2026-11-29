<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class WorkHistory extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'work_histories';

    protected $fillable = [
        'date',
        'title',
        'org',
        'location',
        'bullets',
        'icon',
        'orgIcon',
    ];

    protected $casts = [
        'bullets' => 'json',
    ];
}
