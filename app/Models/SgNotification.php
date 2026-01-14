<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SgNotification extends Model
{
    protected $table = 'sg_notifications';

    protected $fillable = [
        'user_id','type','title','message','level','meta','is_read','read_at'
    ];

    protected $casts = [
        'meta' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function reads(): HasMany
    {
        return $this->hasMany(SgNotificationRead::class, 'notification_id');
    }

    public function scopeForUser($query, $user)
    {
        return $query->where(function ($w) use ($user) {
            $w->whereNull('user_id')
              ->orWhere('user_id', $user->id);
        });
    }
}
