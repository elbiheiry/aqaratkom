<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Ad\Entities\Ad;

class RemoveExpiredFeaturedAds extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'expire:featured-ads';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire featured ads that have expired';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Expire featured ads that have expired
        Ad::where('is_featured', true)
            ->where('featured_expires_at', '<', now())
            ->update(['is_featured' => false,]);
        return Command::SUCCESS;
    }
}
