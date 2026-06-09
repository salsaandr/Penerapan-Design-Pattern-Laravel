<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentElement extends Model
{
    protected $fillable = [
        'type',
        'content'
    ];
}