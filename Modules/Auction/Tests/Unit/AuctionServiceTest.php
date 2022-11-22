<?php

namespace Modules\Auction\Tests\Unit;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class AuctionServiceTest extends TestCase
{
    use DatabaseMigrations;


    public function setUp(): void
    {
        parent::setUp();
        $this->artisan('module:migrate-fresh --seed');
    }

    public function test_new_auction_is_created_with_valid_data()
    {
    }

    public function test_auction_is_updated_with_valid_data()
    {
    }

    public function test_auction_is_deleted_successfully()
    {
    }

    public function test_auction_cannot_terminated_if_its_closed()
    {
    }
}
