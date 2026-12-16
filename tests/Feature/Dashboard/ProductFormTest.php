<?php

namespace Tests\Feature\Dashboard;

use App\Models\product;
use App\Support\Palette;
use Tests\Support\StoreTestCase;

class ProductFormTest extends StoreTestCase
{
    private function asStaff()
    {
        return $this->actingAsStaff($this->makeStaff('admin_produk'));
    }

    private function formPayload(array $override = []): array
    {
        return array_merge([
            'category'        => 'clothes',
            'name'            => 'Kaos Bounce',
            'price'           => 175000,
            'weight'          => 250,
            'release_mode'    => 'now',
            'colors'          => ['Hitam #111111', 'Navy #1e3a8a'],
            'material_choice' => 'Cotton Combed 24s',
            'material_other'  => '',
            'sizes'           => ['S' => '', 'M' => '5', 'L' => '0', 'XL' => ''],
        ], $override);
    }

    public function test_create_form_and_edit_form_open_with_the_new_fields(): void
    {
        $this->asStaff()->get(route('dashboard.produk.create'))
            ->assertOk()
            ->assertSee('Cotton Combed 24s')
            ->assertSee('Polyester Dry-Fit')
            ->assertSee('Pratinjau di toko')
            ->assertSee('name="sizes[XL]"', false);

        $product = $this->makeClothes(['S' => 3, 'M' => 4]);

        $this->asStaff()->get(route('dashboard.produk.edit', $product))
            ->assertOk()
            ->assertSee('Edit produk')
            ->assertSee($product->name);
    }

    public function test_copy_prefills_the_form_from_another_product(): void
    {
        $product = $this->makeClothes(['M' => 5], 150000, ['name' => 'Kaos Asli Disalin']);

        $this->asStaff()->get(route('dashboard.produk.create', ['salin' => $product->id_product]))
            ->assertOk()
            ->assertSee('Data disalin dari')
            ->assertSee('Kaos Asli Disalin');
    }

    public function test_sizes_can_be_left_empty_and_zero_means_sold_out(): void
    {
        $this->asStaff()->post(route('produk.store'), $this->formPayload())
            ->assertRedirect(route('dashboard.produk'));

        $product = product::first();
        $this->assertSame(['L' => 0, 'M' => 5], $product->variants->pluck('stock', 'label')->sortKeys()->all());
        $this->assertTrue($product->is_active);
    }

    public function test_clothes_can_be_saved_when_browser_also_sends_the_empty_accessory_stock(): void
    {
        // Form asli selalu mengirim kolom stok aksesoris (tersembunyi, kosong) walau yang dipilih pakaian
        $this->asStaff()->post(route('produk.store'), $this->formPayload(['stock' => '', 'accessory_type' => 'keychain']))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard.produk'));

        $this->assertSame(1, product::count());
    }

    public function test_accessory_can_be_saved_when_browser_also_sends_empty_clothes_fields(): void
    {
        $this->asStaff()->post(route('produk.store'), $this->formPayload([
            'category'        => 'accessories',
            'accessory_type'  => 'sticker',
            'stock'           => '7',
            'colors'          => [],
            'material_choice' => '',
        ]))->assertSessionHasNoErrors();

        $this->assertSame(7, (int) product::first()->stock);
    }

    public function test_at_least_one_size_stock_is_required(): void
    {
        $this->asStaff()->post(route('produk.store'), $this->formPayload(['sizes' => ['S' => '', 'M' => '', 'L' => '', 'XL' => '']]))
            ->assertSessionHasErrors('variants');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_color_palette_is_saved_as_one_readable_text(): void
    {
        $this->asStaff()->post(route('produk.store'), $this->formPayload())->assertSessionHasNoErrors();

        $color = product::first()->clothes->color;
        $this->assertSame('Hitam #111111, Navy #1e3a8a', $color);
        $this->assertSame(
            [['name' => 'Hitam', 'hex' => '#111111', 'css' => '#111111'], ['name' => 'Navy', 'hex' => '#1e3a8a', 'css' => '#1e3a8a']],
            Palette::parse($color)
        );
    }

    public function test_material_can_be_picked_or_typed_when_not_in_the_list(): void
    {
        $this->asStaff()->post(route('produk.store'), $this->formPayload(['material_choice' => Palette::OTHER, 'material_other' => 'Cotton Twill 270gsm']))
            ->assertSessionHasNoErrors();
        $this->assertSame('Cotton Twill 270gsm', product::first()->clothes->material);

        $this->asStaff()->post(route('produk.store'), $this->formPayload(['material_choice' => Palette::OTHER, 'material_other' => '']))
            ->assertSessionHasErrors('material');
    }

    public function test_palette_parser_handles_legacy_and_css_color_values(): void
    {
        $this->assertSame([], Palette::parse(''));
        $this->assertSame('Black', Palette::parse('Black')[0]['name']);
        $this->assertNull(Palette::parse('Black')[0]['hex']);
        $this->assertCount(1, Palette::parse('rgb(10, 20, 30)'));
        $this->assertSame('#1a1a1a', Palette::parse('#1a1a1a')[0]['hex']);
    }

    public function test_quick_stock_update_changes_only_existing_sizes(): void
    {
        $product = $this->makeClothes(['S' => 1, 'M' => 5]);
        $variants = $product->variants->keyBy('label');

        $this->asStaff()->patch(route('produk.stock', $product), ['sizes' => ['S' => '9', 'M' => '', 'XL' => '7']])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(9, $variants['S']->fresh()->stock);
        $this->assertSame(5, $variants['M']->fresh()->stock);   // kosong = tidak diubah
        $this->assertCount(2, $product->fresh()->variants);     // ukuran baru tidak dibuat lewat jalur cepat
    }

    public function test_quick_stock_update_restocks_a_sold_out_accessory(): void
    {
        $product = $this->makeAccessory(0);
        $product->update(['is_active' => false]);

        $this->asStaff()->patch(route('produk.stock', $product), ['stock' => 12])->assertRedirect();

        $product->refresh();
        $this->assertSame(12, $product->stock);
        $this->assertTrue($product->is_active);

        $this->asStaff()->patch(route('produk.stock', $product), ['stock' => -1])->assertSessionHasErrors('stock');
    }

    public function test_product_list_can_be_searched_and_filtered(): void
    {
        $this->makeClothes(['M' => 5], 150000, ['name' => 'Kaos Aman']);
        $this->makeClothes(['M' => 2], 150000, ['name' => 'Kaos Tipis']);
        $this->makeAccessory(0, 25000, ['name' => 'Gantungan Kosong'])->update(['is_active' => false]);

        $this->asStaff()->get(route('dashboard.produk', ['q' => 'Aman']))
            ->assertSee('Kaos Aman')->assertDontSee('Kaos Tipis');

        $this->asStaff()->get(route('dashboard.produk', ['filter' => 'stok']))
            ->assertSee('Kaos Tipis')->assertDontSee('Kaos Aman');

        $this->asStaff()->get(route('dashboard.produk', ['filter' => 'nonaktif']))
            ->assertSee('Gantungan Kosong')->assertDontSee('Kaos Aman');
    }

    public function test_storefront_shows_one_swatch_per_color(): void
    {
        $product = $this->makeClothes(['M' => 5]);
        $product->clothes->update(['color' => 'Hitam #111111, Cream #f3e9d2']);

        $this->get(route('product_detail.clothes', $product->slug))
            ->assertOk()
            ->assertSee('Hitam')
            ->assertSee('Cream')
            ->assertSee('background: #f3e9d2', false);
    }
}