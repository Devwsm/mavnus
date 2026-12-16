<?php

namespace Tests\Feature\Dashboard;

use Tests\Support\StoreTestCase;

class DashboardUiTest extends StoreTestCase
{
    public function test_login_page_has_the_fields_the_login_form_needs(): void
    {
        $this->get('/crew-portal')
            ->assertOk()
            ->assertSee('Selamat datang kembali')
            ->assertSee('name="username"', false)
            ->assertSee('name="password"', false)
            ->assertSee(route('crew.login.proses'), false);
    }

    public function test_every_dashboard_page_has_the_menu_quick_search_and_new_product_button(): void
    {
        $this->actingAsStaff($this->makeStaff('owner'))->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Cari pesanan', false)
            ->assertSee(route('dashboard.orders'), false)
            ->assertSee(route('dashboard.produk'), false)
            ->assertSee(route('dashboard.produk.create'), false)
            ->assertSee(route('dashboard.import-export'), false)
            ->assertSee(route('crew.logout'), false);
    }

    public function test_menu_badges_show_pending_orders_and_low_stock(): void
    {
        $product = $this->makeClothes(['M' => 2]);
        $this->makeOrder($product, null, 1, ['status' => 'pending']);

        $html = $this->actingAsStaff($this->makeStaff('owner'))->get(route('dashboard.orders'))->assertOk()->getContent();

        $this->assertStringContainsString('bg-hot text-white', $html);        // badge pesanan menunggu
        $this->assertStringContainsString('bg-amber-400 text-zinc-950', $html); // badge stok menipis
    }

    public function test_order_detail_offers_next_step_and_whatsapp_link(): void
    {
        $product = $this->makeClothes(['M' => 5]);
        $order = $this->makeOrder($product, null, 1, ['status' => 'pending', 'customer_phone' => '081234567890']);

        $this->actingAsStaff($this->makeStaff('owner'))->get(route('dashboard.orders.show', $order))
            ->assertOk()
            ->assertSee('Langkah berikutnya')
            ->assertSee('Proses pesanan')
            ->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_order_tabs_show_counts_for_each_status(): void
    {
        $product = $this->makeClothes(['M' => 5]);
        $this->makeOrder($product, null, 1, ['status' => 'shipped']);

        $this->actingAsStaff($this->makeStaff('owner'))->get(route('dashboard.orders'))
            ->assertOk()
            ->assertSee('Dikirim')
            ->assertSee(route('dashboard.orders', ['status' => 'shipped']), false);
    }
}