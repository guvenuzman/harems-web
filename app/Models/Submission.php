<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $guarded = [];

    protected $casts = ['data' => 'array'];

    public const TYPES = [
        'quote' => 'Fason teklif',
        'dealer' => 'Yurt içi bayilik',
        'distributor' => 'Uluslararası distribütörlük',
        'contact' => 'İletişim',
    ];

    public const STATUSES = [
        'new' => 'Yeni',
        'contacted' => 'Görüşüldü',
        'approved' => 'Onaylandı',
        'rejected' => 'Reddedildi',
    ];
}
