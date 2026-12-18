<?php

namespace App\Jobs;

use App\Models\CareerMarketSource;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RefreshJobMarketSnapshotsJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        CareerMarketSource::where('is_active', true)->update([
            'last_collected_at' => now(),
        ]);
    }
}
