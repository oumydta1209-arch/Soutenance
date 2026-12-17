<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pme_id',
        'service_id',
        'title',
        'description',
        'address',
        'requested_date',
        'budget',
        'phone',
        'status',
        'pme_note',
    ];

    protected function casts(): array
    {
        return [
            'requested_date' => 'date',
        ];
    }

    // --- Relations ---

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pme()
    {
        return $this->belongsTo(Pme::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // --- Status Helpers ---

    public function statusBadge(): array
    {
        return match ($this->status) {
            'pending' => ['label' => 'En attente', 'color' => 'warning', 'icon' => 'fa-clock', 'emoji' => '🟡'],
            'accepted' => ['label' => 'Acceptée', 'color' => 'primary', 'icon' => 'fa-thumbs-up', 'emoji' => '🔵'],
            'in_progress' => ['label' => 'En cours', 'color' => 'info', 'icon' => 'fa-spinner', 'emoji' => '🟠'],
            'completed' => ['label' => 'Terminée', 'color' => 'success', 'icon' => 'fa-circle-check', 'emoji' => '🟢'],
            'refused' => ['label' => 'Refusée', 'color' => 'danger', 'icon' => 'fa-circle-xmark', 'emoji' => '🔴'],
            'cancelled' => ['label' => 'Annulée', 'color' => 'secondary', 'icon' => 'fa-ban', 'emoji' => '⚪'],
            default => ['label' => $this->status, 'color' => 'secondary', 'icon' => 'fa-info-circle', 'emoji' => '⚪'],
        };
    }
}

