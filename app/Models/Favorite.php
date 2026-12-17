<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'pme_id'];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function pme()
    {
        return $this->belongsTo(Pme::class);
    }
}
