<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Estate\Entities\EstateMedia;

class DeleteUnUsedMedia extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:unused-media';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete Un Used Media';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        EstateMedia::query()->whereNotNull('new_url')
            ->where('is_deleted', false)
            ->chunk(100, function ($media) {
                foreach ($media as $item) {
                    if (!file_exists(public_path($item->url))) {
                        $item->delete();
                        $item->update(['is_deleted' => true]);
                    }
                }
            });
        return Command::SUCCESS;
    }
}
