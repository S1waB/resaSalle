<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'author',
        'role',
        'action',
        'action_date',
        'action_time',
    ];
}
