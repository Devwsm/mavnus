<?php

namespace Tests\Feature\Dashboard;

use App\Models\User;
use Tests\Support\StoreTestCase;

class DashboardSearchTest extends StoreTestCase
{
    public function test_guest_cannot_search(): void
    {
        $this->get('/dashboard/search?q=arga')->assertRedirect(route('crew.login'));
    }

    public function test_one_keyword_finds_orders_products_and_members(): void
    {
        $staff = $this->makeStaff();
        $product = $this->makeClothes(['M' => 5], 150000, ['name' => 'Kaos Arga Edition']);
        User::factory()->create(['name' => 'Arga Member', 'email' => 'arga@example.com']);
        $this->makeOrder($product, null, 1, ['customer_name' => 'Arga Pembeli']);

        $this->actingAsStaff($staff)->get(route('dashboard.search', ['q' => 'arga']))
            ->assertOk()
            ->assertSee('Pesanan (1)')
            ->assertSee('Produk (1)')
            ->assertSee('Anggota (1)')
            ->assertSee('Kaos Arga Edition')
            ->assertSee('Arga Member');
    }

    public function test_empty_and_array_keywords_do_not_crash(): void
    {
        $staff = $this->makeStaff();

        $this->actingAsStaff($staff)->get(route('dashboard.search'))->assertOk()->assertSee('Mau cari apa?');
        $this->actingAsStaff($staff)->get('/dashboard/search?q[]=x')->assertOk();
    }

    public function test_no_match_shows_empty_state(): void
    {
        $this->actingAsStaff($this->makeStaff())->get(route('dashboard.search', ['q' => 'tidak-ada-apa-apa']))
            ->assertOk()
            ->assertSee('Tidak ada yang cocok');
    }
}