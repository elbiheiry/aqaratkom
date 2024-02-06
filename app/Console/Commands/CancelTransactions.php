<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Transaction\Entities\Transaction;

class CancelTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cancel-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Transaction::query()->select(['id', 'status'])
            ->where('created_at', '<', now()->subMinutes(15))
            ->where('status', 'pending')
            ->get()
            ->update(['status' => 'canceled']);
        return Command::SUCCESS;
    }
}
