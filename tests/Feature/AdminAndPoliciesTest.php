<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAndPoliciesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_from_admin_and_customer_is_forbidden(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_staff_roles_have_correct_policy_permissions(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $gestionnaire = User::factory()->create(['role' => UserRole::Gestionnaire]);
        $preparateur = User::factory()->create(['role' => UserRole::Preparateur]);
        $customer = User::factory()->create(['role' => UserRole::Customer]);

        $product = Product::query()->firstOrFail();

        // Admin can access admin panel & manage users & products (in French)
        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('lang="fr"', false)
            ->assertSee('Tableau de bord')
            ->assertSee('Ventes et Logistique');
        $this->assertTrue($admin->can('viewAny', User::class));
        $this->assertTrue($admin->can('create', Product::class));

        // Gestionnaire can manage products/orders, but NOT users
        $this->actingAs($gestionnaire)->get('/admin')->assertOk();
        $this->assertTrue($gestionnaire->can('create', Product::class));
        $this->assertFalse($gestionnaire->can('viewAny', User::class));

        // Preparateur can view/update orders, view products, but NOT create/delete products
        $this->actingAs($preparateur)->get('/admin')->assertOk();
        $this->assertTrue($preparateur->can('viewAny', Order::class));
        $this->assertTrue($preparateur->can('view', $product));
        $this->assertFalse($preparateur->can('create', Product::class));
        $this->assertFalse($preparateur->can('delete', $product));

        // Customer has no staff permissions
        $this->assertFalse($customer->can('viewAny', Product::class));
    }
}
