<?php

namespace Tests\Feature;

use Database\Seeders\TrekRouteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrekListPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_page_shows_all_treks(): void
    {
        $this->seed(TrekRouteSeeder::class);

        $this->get('/treks')
            ->assertOk()
            ->assertSee('Everest Base Camp')
            ->assertSee('Annapurna Circuit')
            ->assertSee('Langtang Valley')
            ->assertSee('Mardi Himal');
    }

    public function test_list_page_works_without_treks(): void
    {
        $this->get('/treks')
            ->assertOk()
            ->assertSee('No treks have been added yet.');
    }
}
