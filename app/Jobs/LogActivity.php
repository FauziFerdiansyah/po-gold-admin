<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class LogActivity implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int|null $userId;
    public string $action;
    public array $payload;

    public function __construct(int|null $userId, string $action, array $payload = [])
    {
        $this->userId = $userId;
        $this->action = $action;
        $this->payload = $payload;
    }

    public function handle(): void
    {
        DB::table('activity_logs')->insert([
            'user_id' => $this->userId,
            'action' => $this->action,
            'payload' => json_encode($this->payload),
            'ip_address' => $this->payload['ip'] ?? null,
            'user_agent' => $this->payload['ua'] ?? null,
            'is_heavy' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
