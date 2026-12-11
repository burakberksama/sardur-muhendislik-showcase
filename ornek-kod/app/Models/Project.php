<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'title',
        'description',
        'work_date',
        'status',
        'next_service_date',
        'frequency_days',
        'reminder_days_before',
        'reminder_active',
        'notified_at',
    ];

    protected $casts = [
        'work_date' => 'date',
        'next_service_date' => 'date',
        'reminder_active' => 'boolean',
        'notified_at' => 'datetime',
    ];

    /**
     * Müşteri portalındaki tüm sorgular bu kapsamdan geçer: kullanıcı yalnızca
     * kendi oteline ait projeleri görebilir. Oteli olmayan kullanıcıya boş sonuç döner.
     */
    public function scopeForUser($query, User $user)
    {
        return $query->where('hotel_id', $user->hotel_id)->whereNotNull('hotel_id');
    }

    // İlişkiler
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class);
    }

    public function beforeImages()
    {
        return $this->hasMany(ProjectImage::class)->where('type', 'before')->orderBy('order');
    }

    public function afterImages()
    {
        return $this->hasMany(ProjectImage::class)->where('type', 'after')->orderBy('order');
    }

    // Otelin yetkili kişilerinden geçerli e-posta adresi olanlar
    public function notificationContacts()
    {
        return collect($this->hotel?->contacts ?? [])
            ->filter(fn($contact) => filter_var($contact['email'] ?? null, FILTER_VALIDATE_EMAIL))
            ->unique(fn($contact) => strtolower($contact['email']))
            ->values();
    }

    // Scope: Aktif hatırlatıcılar
    public function scopeWithActiveReminders($query)
    {
        return $query->where('reminder_active', true)
            ->whereNotNull('next_service_date');
    }

    // Scope: Yaklaşan temizlikler
    public function scopeUpcomingServices($query, $days = 30)
    {
        return $query->withActiveReminders()
            ->where('next_service_date', '<=', now()->addDays($days))
            ->orderBy('next_service_date', 'asc');
    }

    // Scope: Gecikmiş temizlikler
    public function scopeOverdueServices($query)
    {
        return $query->withActiveReminders()
            ->where('next_service_date', '<', today());
    }

    // Scope: Bugün yapılması gerekenler
    public function scopeDueToday($query)
    {
        return $query->withActiveReminders()
            ->whereDate('next_service_date', today());
    }

    // Kalan gün sayısı
    public function getDaysUntilNextServiceAttribute()
    {
        if (!$this->next_service_date) {
            return null;
        }
        return now()->startOfDay()->diffInDays($this->next_service_date, false);
    }

    // Hatırlatma durumu rengi
    public function getReminderStatusColorAttribute()
    {
        if (!$this->next_service_date) {
            return 'gray';
        }

        $days = $this->days_until_next_service;

        if ($days < 0) {
            return 'danger';
        } elseif ($days <= 7) {
            return 'warning';
        } else {
            return 'success';
        }
    }

    // Hatırlatma durumu metni
    public function getReminderStatusTextAttribute()
    {
        if (!$this->next_service_date) {
            return 'Hatırlama Yok';
        }

        $days = $this->days_until_next_service;

        if ($days < 0) {
            return abs($days) . ' gün gecikmiş!';
        } elseif ($days == 0) {
            return 'Bugün!';
        } elseif ($days <= 7) {
            return $days . ' gün kaldı';
        } else {
            return $days . ' gün kaldı';
        }
    }

    // Temizlik tamamlandı - sonraki tarihi güncelle
    public function completeAndScheduleNext()
    {
        $this->update([
            'work_date' => today(),
            'next_service_date' => today()->addDays($this->frequency_days),
        ]);
    }
}
