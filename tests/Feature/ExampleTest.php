<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Products;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_login_redirects_to_homepage(): void
    {
        User::create([
            'name' => 'TechNova Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post(route('login'), [
            'email' => 'customer@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
    }

    public function test_cart_badge_uses_numeric_session_quantity(): void
    {
        $category = Category::create(['name' => 'Smartphones', 'is_active' => true]);
        $product = Products::create([
            'category_id' => $category->id,
            'name' => 'Test Phone',
            'description' => 'Test product',
            'price' => 499,
            'stock' => 5,
            'main_image' => 'assets/img/products/default-electronics.jpg',
            'is_active' => true,
        ]);

        $response = $this
            ->withSession(['cart' => [$product->id => ['qty' => 2]]])
            ->get(route('home'));

        $response->assertOk();
        $response->assertSee('cart-count-badge', false);
        $response->assertSeeText('2');
        $response->assertDontSee('eyJ', false);
    }

    public function test_checkout_clears_cart_and_redirects_home(): void
    {
        $category = Category::create(['name' => 'Accessories', 'is_active' => true]);
        $product = Products::create([
            'category_id' => $category->id,
            'name' => 'USB-C Hub',
            'description' => 'Test accessory',
            'price' => 79,
            'stock' => 10,
            'main_image' => 'assets/img/products/default-electronics.jpg',
            'is_active' => true,
        ]);

        $response = $this
            ->withSession(['cart' => [$product->id => ['qty' => 1]]])
            ->post(route('chackout.placeOrder'), [
                'first_name' => 'Test Customer',
                'phone' => '1234567890',
                'city' => 'Cairo',
                'address' => '123 Tech Street',
                'payment_method' => 'cod',
                'shipping' => '0',
            ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionMissing('cart');
        $response->assertSessionHas('success', 'Order placed successfully.');
    }

    public function test_admin_dashboard_pages_render_for_admin_users(): void
    {
        $admin = User::create([
            'name' => 'TechNova Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        Category::create(['name' => 'Laptops', 'is_active' => true]);

        $routes = [
            'admin.Dashbord',
            'admin.products.index',
            'admin.categories.index',
            'admin.users.index',
            'admin.reviews.index',
        ];

        foreach ($routes as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }
    }
}
