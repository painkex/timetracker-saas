<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_id',
        'title',
        'description',
        'hourly_rate',
        'status',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function timeEntries()
    {
        return $this->hasMany(TimeEntry::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    // Computed attributes
    public function getTotalHoursAttribute()
    {
        return $this->timeEntries()
            ->whereNotNull('end_time')
            ->get()
            ->sum(function ($entry) {
                return $entry->duration;
            });
    }

    public function getTotalRevenueAttribute()
    {
        return $this->invoices()
            ->billed()
            ->select(\Illuminate\Support\Facades\DB::raw('SUM(amount + vat_amount) as total'))
            ->first()
            ->total ?? 0;
    }

    // Scopes
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
