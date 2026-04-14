<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Popup extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'image',
        'button_text',
        'button_url',
        'start_date',
        'end_date',
        'is_active',
        'show_once',
        'order',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'show_once' => 'boolean',
    ];

    // Scope: Aktif ve tarihi uygun pop-up'lar
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }

    // Şu an gösterilecek pop-up
    public static function getCurrent()
    {
        return self::active()
            ->orderBy('order', 'asc')
            ->first();
    }
}
