<?php

namespace App\Console\Commands;

use App\Jobs\ConvertLicensedAdsJob;
use Illuminate\Console\Command;
use Modules\Ad\Entities\Ad;

class ConvertLicensedAds extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'convert:licensed-ads';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Convert Licensed Ads';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Ad::query()->where('is_licensed', true)
            ->with(['estate'])
            ->where('is_converted', false)
            ->where('is_failed', false)
            ->where('has_new_details', false)
            ->chunk(100, function ($ads) {
                foreach ($ads as $ad) {
                    ConvertLicensedAdsJob::dispatch($ad);
                }
            });
        return Command::SUCCESS;
    }
}
