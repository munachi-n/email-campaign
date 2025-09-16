<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(
        public Campaign $campaign,
        public Recipient $recipient
    ) {}

    public function handle(): void
    {
        $content = $this->campaign->template->render([
            'email' => $this->recipient->email,
            'name' => $this->recipient->name,
        ]);

        try {
            Mail::send([], [], function ($message) use ($content) {
                $message->to($this->recipient->email)
                    ->subject($this->campaign->subject)
                    ->html($content);
            });
            
            $this->recipient->last_sent_at = now();
            $this->recipient->save();
        } catch (\Exception $e) {
            $this->release(60);
        }
    }
}
