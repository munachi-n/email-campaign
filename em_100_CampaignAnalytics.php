<?php
namespace App\Services;

class CampaignAnalytics
{
    public function getCampaignStats(int $campaignId): array
    {
        $stats = CampaignStats::where('campaign_id', $campaignId)->first();
        
        return [
            'sent' => $stats->sent ?? 0,
            'delivered' => $stats->delivered ?? 0,
            'opened' => $stats->opened ?? 0,
            'clicked' => $stats->clicked ?? 0,
            'bounced' => $stats->bounced ?? 0,
            'unsubscribed' => $stats->unsubscribed ?? 0,
            'open_rate' => $stats->open_rate ?? 0,
            'click_rate' => $stats->click_rate ?? 0,
        ];
    }

    public function getOverallStats(): array
    {
        $totalStats = CampaignStats::selectRaw('
            SUM(sent) as total_sent,
            SUM(opened) as total_opened,
            SUM(clicked) as total_clicked
        ')->first();

        return [
            'total_sent' => $totalStats->total_sent ?? 0,
            'total_opened' => $totalStats->total_opened ?? 0,
            'total_clicked' => $totalStats->total_clicked ?? 0,
        ];
    }
}
