<?php

namespace Tests\Feature\Store;

use Tests\Support\StoreTestCase;

/**
 * Pastikan tampilan baru (beranda, kategori, login/daftar, akun) tetap tampil dan
 * elemen-elemen yang dipakai JavaScript tidak hilang.
 */
class PageUiTest extends StoreTestCase
{
    public function test_home_renders_header_search_cart_and_category_counts(): void
    {
        $this->makeClothes(['M' => 5]);

        $html = $this->get('/')->assertOk()->getContent();

        foreach (['id="mvHeader"', 'id="searchPanel"', 'id="cartDrawer"', 'data-search-open', 'data-cart-open'] as $needle) {
            $this->assertStringContainsString($needle, $html);
        }
        $this->assertStringContainsString('data-count="1"', $html);
        $this->assertStringContainsString('Kaos Test', $html);
    }

    public function test_home_is_still_ok_without_products(): void
    {
        $this->get('/')->assertOk()->assertSee('data-count="0"', false);
    }

    public function test_listing_shows_light_pagination_when_many_products(): void
    {
        for ($i = 0; $i < 13; $i++) {
            $this->makeClothes(['M' => 5]);
        }

        $this->get('/clothes')->assertOk()
            ->assertSee('rel="next"', false)
            ->assertSee('id="priceSheet"', false);
    }

    public function test_price_filter_chip_is_shown_and_bad_input_is_ignored(): void
    {
        $this->makeClothes(['M' => 5], 100000);

        $this->get('/clothes?price_min=50000&price_max=200000')->assertOk()->assertSee('Rp50.000', false);
        $this->get('/clothes?price_min[]=1')->assertOk();
    }

    public function test_auth_pages_keep_their_fields(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('name="email"', false)->assertSee('name="password"', false);

        $this->get('/register')->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('id="pwStrength"', false);
    }
}