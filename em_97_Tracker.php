<?php
namespace App\Services;

class EmailTracker
{
    public function trackOpen(int $campaignId, int $recipientId): void
    {
        $stats = CampaignStats::firstOrCreate(['campaign_id' => $campaignId]);
        $stats->increment('opened');
    }

    public function trackClick(int $campaignId, int $recipientId, string $url): void
    {
        $stats = CampaignStats::firstOrCreate(['campaign_id' => $campaignId]);
        $stats->increment('clicked');
        
        ClickLog::create([
            'campaign_id' => $campaignId,
            'recipient_id' => $recipientId,
            'url' => $url,
        ]);
    }

    public function trackBounce(int $campaignId, int $recipientId): void
    {
        $stats = CampaignStats::firstOrCreate(['campaign_id' => $campaignId]);
        $stats->increment('bounced');
        
        Recipient::find($recipientId)->update(['status' => 'bounced']);
    }
}
