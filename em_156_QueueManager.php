<?php
namespace App\Services;

class QueueManager
{
    public function dispatchCampaign(Campaign $campaign): void
    {
        $recipients = $campaign->recipients()->where('status', 'active')->get();
        
        foreach ($recipients as $recipient) {
            SendEmailJob::dispatch($campaign, $recipient)
                ->onQueue('emails')
                ->delay(now()->addSeconds(rand(1, 300)));
        }
    }

    public function processQueue(): void
    {
        $queue = 'emails';
        // Process pending jobs
    }

    public function retryFailed(): int
    {
        return 0;
    }
}
