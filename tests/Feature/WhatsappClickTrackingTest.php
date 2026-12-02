<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsappClickTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracking_hook_can_report_product_context_with_analytics(): void
    {
        $this->app['env'] = 'production';
        config([
            'services.google_analytics.measurement_id' => 'G-TEST123456',
            'services.google_ads.id' => 'AW-TEST123456',
            'services.google_ads.labels.whatsapp' => 'whatsapp-test-label',
        ]);

        $category = Category::create([
            'name' => 'Genset',
            'slug' => 'genset',
            'type' => 'produk',
            'icon' => 'bolt',
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Genset 150 KVA',
            'slug' => 'genset-150-kva',
            'description' => 'Genset kapasitas 150 KVA.',
            'status' => true,
        ]);

        $response = $this->get(route('products.show', $product));

        $response
            ->assertOk()
            ->assertSee('data-product-name="Genset 150 KVA"', false)
            ->assertSee("window.gtag('event', 'conversion', {", false)
            ->assertSee('send_to: "AW-TEST123456\\/whatsapp-test-label"', false)
            ->assertSee('page_source: window.location.pathname', false)
            ->assertSee('product_name: productName', false)
            ->assertSee('whatsapp_message: message || undefined', false)
            ->assertSee("transport_type: 'beacon'", false)
            ->assertSee('typeof window.gtag === \'function\'', false)
            ->assertSee('googletagmanager.com/gtag/js?id=G-TEST123456', false)
            ->assertSee('gtag(\'config\', "G-TEST123456")', false)
            ->assertSee('gtag(\'config\', "AW-TEST123456")', false)
            ->assertDontSee('googletagmanager.com/gtm.js', false)
            ->assertDontSee('GTM-', false);

        $trackingScript = $response->getContent();
        $this->assertStringContainsString("const message = whatsappUrl.searchParams.get('text') || '';", $trackingScript);
        $this->assertStringContainsString("target?.closest('a[href*=\"wa.me/\"]')", $trackingScript);
    }
}
