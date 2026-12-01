<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryMetadataTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_titles_escape_encoded_ampersands_once_in_all_title_metadata(): void
    {
        $category = Category::create([
            'name' => 'Furniture &amp; Seating',
            'slug' => 'encoded-title-fixture',
            'type' => 'produk',
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Fixture product',
            'slug' => 'encoded-title-fixture-product',
            'status' => true,
        ]);

        $this->get(route('products.category', ['slug' => $category->slug]))
            ->assertOk()
            ->assertSee('<title>Sewa Furniture &amp; Seating | Kaizen Kreasi Indonesia</title>', false)
            ->assertSee('<meta property="og:title" content="Sewa Furniture &amp; Seating | Kaizen Kreasi Indonesia">', false)
            ->assertSee('<meta name="twitter:title" content="Sewa Furniture &amp; Seating | Kaizen Kreasi Indonesia">', false);
    }

    public function test_default_category_description_ends_at_a_complete_sentence_within_160_characters(): void
    {
        $category = Category::create([
            'name' => 'Category with a long display name for description truncation',
            'slug' => 'long-description-fixture',
            'type' => 'produk',
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Fixture product',
            'slug' => 'long-description-fixture-product',
            'status' => true,
        ]);

        $content = $this->get(route('products.category', ['slug' => $category->slug]))
            ->assertOk()
            ->getContent();

        preg_match('/<meta name="description" content="([^"]*)"/', $content, $matches);
        $this->assertArrayHasKey(1, $matches);
        $description = html_entity_decode($matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $this->assertLessThanOrEqual(160, mb_strlen($description));
        $this->assertStringEndsWith('.', $description);
        $this->assertFalse(str_ends_with($description, '...'));
    }

    public function test_category_descriptions_escape_ampersands_once_in_all_description_metadata(): void
    {
        $category = Category::create([
            'name' => 'Tenda & Karpet',
            'slug' => 'ampersand-description-fixture',
            'type' => 'produk',
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Fixture product',
            'slug' => 'ampersand-description-fixture-product',
            'status' => true,
        ]);

        $content = $this->get(route('products.category', ['slug' => $category->slug]))
            ->assertOk()
            ->getContent();

        preg_match_all('/<meta\b[^>]*(?:name="description"|property="og:description"|name="twitter:description")[^>]*>/i', $content, $metaTags);
        $this->assertCount(3, $metaTags[0]);
        $this->assertDoesNotMatchRegularExpression('/&amp;amp;/i', implode(' ', $metaTags[0]));
        $this->assertSame(3, substr_count(implode(' ', $metaTags[0]), 'Tenda &amp; Karpet'));
    }

    public function test_category_landing_includes_unique_metadata_contact_cta_and_service_summary(): void
    {
        $category = Category::create([
            'name' => 'Genset & Power',
            'slug' => 'genset-power',
            'type' => 'produk',
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Genset 150 KVA',
            'slug' => 'category-audit-genset',
            'status' => true,
        ]);
        $relatedCategory = Category::create([
            'name' => 'Sound System',
            'slug' => 'sound-system',
            'type' => 'produk',
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $relatedCategory->id,
            'name' => 'Speaker Event',
            'slug' => 'category-audit-speaker',
            'status' => true,
        ]);

        $content = $this->get(route('products.category', ['slug' => $category->slug]))
            ->assertOk()
            ->assertSee('<h1 class="section-title mb-3">Sewa Genset Jakarta dan Jabodetabek</h1>', false)
            ->assertSee('Tanya via WhatsApp')
            ->assertSee('event+di+Jabodetabek')
            ->assertSee('Area layanan: Jakarta, Bekasi, Depok, Bogor, dan Tangerang.')
            ->assertSee('Alur pemesanan:')
            ->assertSee('href="'.route('contact').'"', false)
            ->assertSee(route('products.category', ['slug' => 'sound-system']), false)
            ->getContent();

        preg_match('/<title>(.*?)<\/title>/', $content, $titleMatches);
        preg_match('/<meta name="description" content="([^"]*)"/', $content, $descriptionMatches);
        $this->assertArrayHasKey(1, $titleMatches);
        $this->assertArrayHasKey(1, $descriptionMatches);
        $this->assertLessThanOrEqual(60, mb_strlen(html_entity_decode($titleMatches[1], ENT_QUOTES | ENT_HTML5)));
        $this->assertLessThanOrEqual(155, mb_strlen(html_entity_decode($descriptionMatches[1], ENT_QUOTES | ENT_HTML5)));
        $this->assertSame(1, substr_count($content, '<h1'));
    }
}
