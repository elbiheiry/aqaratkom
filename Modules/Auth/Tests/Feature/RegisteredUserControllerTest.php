<?php

namespace Modules\Auth\Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Testing\Fluent\AssertableJson;
use Modules\Auth\Entities\User;
use Tests\TestCase;


class RegisteredUserControllerTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
        $this->artisan('module:migrate-refresh --seed');
    }

    public function test_phone_number_is_unique()
    {
        User::factory()->create(['phone' => '+966541515113']);

        $this->postJson(
            'api/v1/auth/register',
            [
                'name' => 'john doe',
                'phone' => '+966541515113',
                'password' => 'password',
                'password_confirmation' => 'password',
                'type' => 'customer'
            ]
        )->assertStatus(422);
    }

    public function test_register_data_is_valid()
    {
        $this->postJson(
            'api/v1/auth/register',
            [
                'name' => 'john doe',
                'phone' => '+9665415113',
                'password' => 'pa$sword',
                'password_confirmation' => '',
                'type' => 'customer'
            ]
        )->assertStatus(422);
    }

    public function test_user_data_is_returned_after_register()
    {
        $this->postJson(
            'api/v1/auth/register',
            [
                'name' => 'john doe',
                'phone' => '+9665415151',
                'email' => 'test@mail.com',
                'password' => 'pa$sword',
                'password_confirmation' => 'pa$sword',
                'type' => 'customer'
            ]
        )->assertJson(
            fn (AssertableJson $json) =>
            $json->hasAll([
                'id',
                'uuid',
                'name',
                'email',
                'phone',
                'created_at',
                'updated_at'
            ])
        );
    }
}
