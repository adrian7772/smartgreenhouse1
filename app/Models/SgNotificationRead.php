<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SgNotificationRead extends Model
{
    protected $table = 'sg_notification_reads';

    protected $fillable = [
        'notification_id',
        'user_id',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];
}
