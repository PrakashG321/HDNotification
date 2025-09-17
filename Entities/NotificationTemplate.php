<?php

namespace Modules\NotificationNew\Entities;

use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    protected $fillable = ['key', 'content', 'channels'];

    protected $casts = [
        'channels' => 'array',
    ];
}
