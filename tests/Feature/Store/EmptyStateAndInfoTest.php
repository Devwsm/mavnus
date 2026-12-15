<?php

namespace Tests\Feature\Store;

use App\Models\User;
use Tests\Support\StoreTestCase;

class EmptyStateAndInfoTest extends StoreTestCase
{
    public function test_empty_home_shows_member_and_newsletter_cards_for_guest(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('Segera hadir', $html);
        $this->assertStringContainsString('Kartu member', $html);
        $this->assertStringContainsString(route('register'), $html);
        $this->assertStringContainsString('Mau dikabari duluan?', $html);
    }

    public function test_empty_home_member_card_greets_logged_in_user(): void
    {
        $user = User::factory()->create(['name' => 'Budi Santoso']);

        $this->actingAs($user)->get('/')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Buka akunku');
    }

    public function test_empty_category_page_shows_other_category_card(): void
    {
        $this->get('/clothes')->assertOk()->assertSee(route('accessoris'), false);
        $this->get('/accessoris')->assertOk()->assertSee(route('clothes'), false);
    }

    public function test_price_filter_without_match_offers_reset(): void
    {
        $this->makeClothes(['M' => 5], 100000);

        $this->get('/clothes?price_min=900000')
            ->assertOk()
            ->assertSee('Tidak ada yang cocok')
            ->assertSee('Reset');
    }

    public function test_empty_state_follows_selected_language(): void
    {
        $this->withCookie('locale', 'en')->get('/')
            ->assertOk()
            ->assertSee('Coming soon')
            ->assertSee('Member card');
    }

    public function test_info_page_uses_real_contact_data_not_placeholders(): void
    {
        $html = $this->get('/info')->assertOk()->getContent();

        foreach (['info@whisnusantika.com', 'marketing@whisnusantika.com', 'legal@whisnusantika.com', 'PT Whisnu Santika Musik'] as $real) {
            $this->assertStringContainsString($real, $html);
        }
        $this->assertStringContainsString('https://whisnusantika.com/privasi', $html);
        $this->assertStringContainsString('https://www.instagram.com/whisnusantika', $html);

        $this->assertStringNotContainsString('xxxx', $html);
        $this->assertStringNotContainsString('support@mavnus.com', $html);
    }

    public function test_orders_empty_state_for_new_member_has_shop_links(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/account/orders')
            ->assertOk()
            ->assertSee('Mulai belanja')
            ->assertSee(route('accessoris'), false);
    }
}