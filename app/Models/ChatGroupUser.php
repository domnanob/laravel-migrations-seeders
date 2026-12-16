<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatGroupUser extends Model
{
    protected $fillable = [
        'chat_group_id',
        'user_id',
    ];
    public $timestamps = false;
}
