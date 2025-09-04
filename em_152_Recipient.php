<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    protected $fillable = [
        'email',
        'name',
        'status',
        'last_sent_at',
    ];

    protected $casts = [
        'last_sent_at' => 'datetime',
    ];

    public function campaigns()
    {
        return $this->belongsToMany(Campaign::class, 'campaign_recipients');
    }

    public function canReceive(): bool
    {
        return $this->status === 'active';
    }
}
