<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['pme_id', 'title', 'description', 'price', 'image', 'availability', 'extra_fields'];

    protected function casts(): array
    {
        return ['extra_fields' => 'array'];
    }

    public function pme()
    {
        return $this->belongsTo(Pme::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function views()
    {
        return $this->hasMany(ProfileView::class);
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function availabilityBadge(): array
    {
        return match ($this->availability) {
            'on_appointment' => ['label' => 'Sur rendez-vous', 'badge' => 'warning', 'icon' => 'fa-calendar-check', 'emoji' => '🟡'],
            'unavailable' => ['label' => 'Indisponible temporairement', 'badge' => 'danger', 'icon' => 'fa-circle-xmark', 'emoji' => '🔴'],
            default => ['label' => 'Disponible immédiatement', 'badge' => 'success', 'icon' => 'fa-circle-check', 'emoji' => '🟢'],
        };
    }
}
