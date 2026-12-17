<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_id',
        'reportable_type',
        'reportable_id',
        'reason',
        'description',
        'status',
        'admin_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    // --- Relations ---

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function reportable()
    {
        return $this->morphTo();
    }

    // --- Helpers ---

    public function statusBadge(): array
    {
        return match ($this->status) {
            'pending' => ['label' => 'En attente', 'color' => 'warning', 'icon' => 'fa-clock'],
            'in_progress' => ['label' => 'En cours', 'color' => 'info', 'icon' => 'fa-spinner'],
            'resolved' => ['label' => 'Traité', 'color' => 'success', 'icon' => 'fa-check-circle'],
            'dismissed' => ['label' => 'Rejeté / Ignoré', 'color' => 'secondary', 'icon' => 'fa-ban'],
            default => ['label' => $this->status, 'color' => 'secondary', 'icon' => 'fa-circle'],
        };
    }

    public function targetTypeLabel(): string
    {
        return match ($this->reportable_type) {
            Pme::class, 'pme' => 'PME / Entreprise',
            Service::class, 'service' => 'Service',
            Review::class, 'review' => 'Avis client',
            default => class_basename($this->reportable_type),
        };
    }
}

