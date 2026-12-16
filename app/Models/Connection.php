<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Connection extends Model
{
    use HasFactory;
    //
    protected $fillable = [
        'who_id',
        'whom_id',
        'accepted_at',
    ];
    public $timestamps = false;
}
