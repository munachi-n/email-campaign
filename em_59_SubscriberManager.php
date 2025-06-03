<?php
namespace App\Services;

class SubscriberManager
{
    public function subscribe(string $email, string $name = null): Recipient
    {
        return Recipient::firstOrCreate(
            ['email' => $email],
            ['name' => $name, 'status' => 'active']
        );
    }

    public function unsubscribe(string $email): bool
    {
        $recipient = Recipient::where('email', $email)->first();
        if ($recipient) {
            $recipient->status = 'unsubscribed';
            $recipient->save();
            return true;
        }
        return false;
    }

    public function importFromCsv(string $filePath): int
    {
        $count = 0;
        $handle = fopen($filePath, 'r');
        
        while (($row = fgetcsv($handle)) !== false) {
            $this->subscribe($row[0], $row[1] ?? null);
            $count++;
        }
        
        fclose($handle);
        return $count;
    }

    public function getActiveCount(): int
    {
        return Recipient::where('status', 'active')->count();
    }
}
