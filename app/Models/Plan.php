<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'duration days',   // typo dari modul, biarkan persis
        'description'
    ];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}