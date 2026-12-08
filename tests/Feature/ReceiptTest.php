<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReceiptTest extends TestCase
{
    use RefreshDatabase;

    private function makeTransaction(User $cashier): Transaction
    {
        $product = Product::create(['code' => 'P001', 'name' => 'Kopi Susu', 'price' => 12500, 'stock' => 10]);

        $t = Transaction::create([
            'user_id' => $cashier->id,
            'invoice_no' => 'INV-TEST-001',
            'total' => 25000,
            'paid' => 50000,
            'change' => 25000,
        ]);
        $t->items()->create(['product_id' => $product->id, 'price' => 12500, 'qty' => 2, 'subtotal' => 25000]);

        return $t;
    }

    public function test_cashier_can_view_receipt_of_own_transaction(): void
    {
        config(['store.name' => 'Toko Maju', 'store.footer' => 'Sampai jumpa']);
        $cashier = User::factory()->create(['role' => 'cashier']);
        $t = $this->makeTransaction($cashier);

        $this->actingAs($cashier)->get(route('transactions.receipt', $t))
            ->assertOk()
            ->assertSee('Toko Maju')
            ->assertSee('INV-TEST-001')
            ->assertSee('Kopi Susu')
            ->assertSee('2 x 12.500', false)
            ->assertSee('Rp 25.000')
            ->assertSee('Rp 50.000')
            ->assertSee('Sampai jumpa')
            ->assertDontSee("addEventListener('load'", false); // no autoprint by default
    }

    public function test_autoprint_flag_adds_print_script(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $t = $this->makeTransaction($cashier);

        $this->actingAs($cashier)->get(route('transactions.receipt', ['transaction' => $t, 'autoprint' => 1]))
            ->assertOk()
            ->assertSee("addEventListener('load'", false);
    }

    public function test_cashier_cannot_view_receipt_of_another_cashiers_transaction(): void
    {
        $owner = User::factory()->create(['role' => 'cashier']);
        $other = User::factory()->create(['role' => 'cashier']);
        $t = $this->makeTransaction($owner);

        $this->actingAs($other)->get(route('transactions.receipt', $t))->assertForbidden();
    }

    public function test_admin_can_view_any_receipt(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $admin = User::factory()->create(['role' => 'admin']);
        $t = $this->makeTransaction($cashier);

        $this->actingAs($admin)->get(route('transactions.receipt', $t))->assertOk();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $t = $this->makeTransaction($cashier);

        $this->get(route('transactions.receipt', $t))->assertRedirect(route('login'));
    }

    public function test_receipt_time_uses_store_timezone(): void
    {
        config(['store.timezone' => 'Asia/Jakarta']);
        $cashier = User::factory()->create(['role' => 'cashier']);
        $t = $this->makeTransaction($cashier);
        $t->forceFill(['created_at' => '2026-12-08 14:30:00'])->save(); // UTC

        $this->actingAs($cashier)->get(route('transactions.receipt', $t))
            ->assertSee('08/12/2026 21:30');
    }
}
