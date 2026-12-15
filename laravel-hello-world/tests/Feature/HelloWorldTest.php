<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    public function test_home_page_displays_hello_world_laravel_and_demo_links(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertViewIs('welcome')
            ->assertSee('Hello World Laravel')
            ->assertSee(route('helo'), false)
            ->assertSee(route('hello'), false)
            ->assertSee(route('halo'), false)
            ->assertSee(route('halo.juga'), false)
            ->assertSee(route('products.display'), false);
    }

    public function test_helo_closure_route_returns_hello_world(): void
    {
        $response = $this->get('/helo');

        $response->assertOk();
        $this->assertSame('Hello World', $response->getContent());
    }

    public function test_hello_controller_route_returns_hello_world(): void
    {
        $response = $this->get('/hello');

        $response->assertOk();
        $this->assertSame('Hello World', $response->getContent());
    }

    public function test_halo_closure_route_returns_halo_bro(): void
    {
        $response = $this->get('/halo');

        $response->assertOk();
        $this->assertSame('Halo, bro', $response->getContent());
    }

    public function test_halo_juga_renders_site_blade_view_with_salam(): void
    {
        $response = $this->get('/halo-juga');

        $response->assertOk()
            ->assertViewIs('site.halo_juga')
            ->assertViewHas('salam', 'halo juga, bro')
            ->assertSee('halo juga, bro');
    }

    public function test_products_renders_display_blade_view(): void
    {
        $response = $this->get('/products');

        $response->assertOk()
            ->assertViewIs('product.display')
            ->assertSee('View display product siap');
    }
}
