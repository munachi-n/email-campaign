<?php
namespace App\Services;

class CampaignScheduler
{
    public function schedule(Campaign $campaign, $scheduledAt): void
    {
        $campaign->scheduled_at = $scheduledAt;
        $campaign->status = 'scheduled';
        $campaign->save();
    }

    public function sendNow(Campaign $campaign): void
    {
        $campaign->status = 'sending';
        $campaign->sent_at = now();
        $campaign->save();

        app(QueueManager::class)->dispatchCampaign($campaign);
    }

    public function processScheduled(): int
    {
        $campaigns = Campaign::where('status', 'scheduled')
            ->where('scheduled_at', '<=', now())
            ->get();

        foreach ($campaigns as $campaign) {
            $this->sendNow($campaign);
        }

        return $campaigns->count();
    }
}
