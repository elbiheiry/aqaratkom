<?php

namespace Modules\Auction\Tests\Unit;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class BidServiceTest extends TestCase
{

    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
        $this->artisan('module:migrate-fresh --seed');
    }

    public function test_new_bid_cannot_be_created_if_auction_is_not_in_process()
    {
    }

    public function test_new_bid_cannot_be_created_if_amount_is_not_enough()
    {
    }
}
