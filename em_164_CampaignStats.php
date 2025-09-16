<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignStats extends Model
{
    protected $fillable = [
        'campaign_id',
        'sent',
        'delivered',
        'opened',
        'clicked',
        'bounced',
        'unsubscribed',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function getOpenRateAttribute(): float
    {
        return $this->sent > 0 ? ($this->opened / $this->sent) * 100 : 0;
    }

    public function getClickRateAttribute(): float
    {
        return $this->sent > 0 ? ($this->clicked / $this->sent) * 100 : 0;
    }
}
