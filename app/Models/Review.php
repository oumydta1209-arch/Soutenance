<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'pme_id', 'rating', 'comment', 'reply'];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function pme()
    {
        return $this->belongsTo(Pme::class);
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }
}
