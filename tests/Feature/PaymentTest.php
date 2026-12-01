<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private string $adminPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminPath = config('admin.path');
        $this->actingAs(User::factory()->create());
    }

    public function test_adding_month_one_payment_places_client_in_new_registered(): void
    {
        $client = Client::createWithNextCode([
            'full_name' => 'Kasun Perera',
            'programme' => 'aesthetic',
        ]);

        $response = $this->post("/{$this->adminPath}/payments", [
            'client_id' => $client->id,
            'month_number' => 1,
            'method' => 'bank_transfer',
            'reference_number' => 'REF-1001',
            'amount' => '15000.00',
            'bank_name' => 'Commercial Bank',
            'paid_on' => '2026-11-25',
        ]);

        $response->assertRedirect("/{$this->adminPath}/payments");

        $this->assertDatabaseHas('payments', [
            'client_id' => $client->id,
            'month_number' => 1,
            'method' => 'bank_transfer',
            'reference_number' => 'REF-1001',
            'plan_sent' => false,
        ]);

        $page = $this->get("/{$this->adminPath}/payments");
        $page->assertOk();
        $page->assertSee('Kasun Perera');
        $page->assertSee('LKR 15,000.00');
        $page->assertSee('REF-1001');
        $page->assertSee('Register');
    }

    public function test_payments_must_be_paid_in_sequential_order(): void
    {
        $client = Client::createWithNextCode([
            'full_name' => 'Order Test',
            'programme' => 'aesthetic',
        ]);

        // Trying to pay month 2 before month 1
        $outOfOrder1 = $this->from("/{$this->adminPath}/payments")->post("/{$this->adminPath}/payments", [
            'client_id' => $client->id,
            'month_number' => 2,
            'method' => 'paypal',
            'amount' => 4343,
            'paid_on' => '2026-12-01',
        ]);

        $outOfOrder1->assertRedirect("/{$this->adminPath}/payments");
        $outOfOrder1->assertSessionHasErrors([
            'month_number' => 'Month 1 must be paid first.',
        ]);

        // Pay month 1, then try to pay month 3 before month 2
        Payment::create([
            'client_id' => $client->id,
            'month_number' => 1,
            'method' => 'paypal',
            'amount' => 4343,
            'paid_on' => '2026-11-01',
        ]);

        $outOfOrder2 = $this->from("/{$this->adminPath}/payments")->post("/{$this->adminPath}/payments", [
            'client_id' => $client->id,
            'month_number' => 3,
            'method' => 'paypal',
            'amount' => 4343,
            'paid_on' => '2026-12-01',
        ]);

        $outOfOrder2->assertRedirect("/{$this->adminPath}/payments");
        $outOfOrder2->assertSessionHasErrors([
            'month_number' => 'Month 2 must be paid first.',
        ]);
    }

    public function test_duplicate_month_and_beyond_month_six_are_blocked(): void
    {
        $client = Client::createWithNextCode([
            'full_name' => 'Nimali Silva',
            'programme' => 'hourglass',
        ]);

        Payment::create([
            'client_id' => $client->id,
            'month_number' => 1,
            'method' => 'paypal',
            'amount' => 60,
            'paid_on' => '2026-11-01',
        ]);

        // Duplicate month 1
        $duplicate = $this->from("/{$this->adminPath}/payments")->post("/{$this->adminPath}/payments", [
            'client_id' => $client->id,
            'month_number' => 1,
            'method' => 'paypal',
            'amount' => 60,
            'paid_on' => '2026-11-02',
        ]);

        $duplicate->assertRedirect("/{$this->adminPath}/payments");
        $duplicate->assertSessionHasErrors([
            'month_number' => "Month 1 has already been paid for {$client->client_code}.",
        ]);

        // Beyond month 6
        $beyondSix = $this->from("/{$this->adminPath}/payments")->post("/{$this->adminPath}/payments", [
            'client_id' => $client->id,
            'month_number' => 7,
            'method' => 'paypal',
            'amount' => 60,
            'paid_on' => '2026-11-02',
        ]);

        $beyondSix->assertRedirect("/{$this->adminPath}/payments");
        $beyondSix->assertSessionHasErrors([
            'month_number' => 'Payments cannot go beyond month 6.',
        ]);
    }

    public function test_register_flow_moves_client_to_in_progress(): void
    {
        $client = Client::createWithNextCode([
            'full_name' => 'Amal Fernando',
            'programme' => 'aesthetic',
        ]);

        $payment = Payment::create([
            'client_id' => $client->id,
            'month_number' => 1,
            'method' => 'bank_transfer',
            'reference_number' => 'REF-2002',
            'amount' => 15000,
            'paid_on' => '2026-11-20',
        ]);

        $response = $this->post("/{$this->adminPath}/payments/clients/{$client->id}/register", [
            'whatsapp_number' => '+94 77 123 4567',
            'hevy_added' => '1',
        ]);

        $response->assertRedirect("/{$this->adminPath}/payments");

        $client->refresh();
        $payment->refresh();

        $this->assertSame(Client::STATUS_IN_PROGRESS, $client->status);
        $this->assertSame(1, $client->current_month);
        $this->assertSame(1, $client->months_paid);
        $this->assertSame('2026-11-20', $client->month_started_at->toDateString());
        $this->assertTrue($client->hevy_added);
        $this->assertSame('+94 77 123 4567', $client->whatsapp_number);
        $this->assertTrue($payment->plan_sent);
    }

    public function test_plan_sent_flow_updates_current_month_and_clears_renewed(): void
    {
        $client = Client::createWithNextCode([
            'full_name' => 'Saman Jaya',
            'programme' => 'aesthetic',
        ]);
        $client->update([
            'status' => Client::STATUS_IN_PROGRESS,
            'current_month' => 1,
            'months_paid' => 2,
            'month_started_at' => '2026-10-15',
        ]);

        $payment = Payment::create([
            'client_id' => $client->id,
            'month_number' => 2,
            'method' => 'paypal',
            'amount' => 60,
            'paid_on' => '2026-11-28',
            'plan_sent' => false,
        ]);

        $this->get("/{$this->adminPath}/payments")
            ->assertOk()
            ->assertSee('Month 2')
            ->assertSee('Plan Sent');

        $this->post("/{$this->adminPath}/payments/{$payment->id}/plan-sent")
            ->assertRedirect("/{$this->adminPath}/payments");

        $payment->refresh();
        $client->refresh();

        $this->assertTrue($payment->plan_sent);
        $this->assertSame(2, $client->current_month);
        $this->assertSame('2026-11-28', $client->month_started_at->toDateString());
        $this->assertSame(Client::STATUS_IN_PROGRESS, $client->status);
    }

    public function test_plan_ended_and_three_month_red_alert_and_auto_move_to_renewed(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-01'));

        // Client 1: ended 10 days ago (started 2026-10-21 -> ended 2026-11-21)
        $recentEnded = Client::createWithNextCode([
            'full_name' => 'Recent Ended',
            'programme' => 'aesthetic',
        ]);
        Payment::create([
            'client_id' => $recentEnded->id,
            'month_number' => 1,
            'method' => 'paypal',
            'amount' => 4343,
            'paid_on' => '2026-10-21',
            'plan_sent' => true,
        ]);
        $recentEnded->update([
            'status' => Client::STATUS_IN_PROGRESS,
            'current_month' => 1,
            'months_paid' => 1,
            'month_started_at' => '2026-10-21',
        ]);

        // Client 2: ended >3 months ago (started 2026-07-01 -> ended 2026-08-01)
        $oldEnded = Client::createWithNextCode([
            'full_name' => 'Old Ended',
            'programme' => 'hourglass',
        ]);
        Payment::create([
            'client_id' => $oldEnded->id,
            'month_number' => 1,
            'method' => 'paypal',
            'amount' => 4343,
            'paid_on' => '2026-07-01',
            'plan_sent' => true,
        ]);
        $oldEnded->update([
            'status' => Client::STATUS_IN_PROGRESS,
            'current_month' => 1,
            'months_paid' => 1,
            'month_started_at' => '2026-07-01',
        ]);

        $page = $this->get("/{$this->adminPath}/payments");
        $page->assertOk();
        $page->assertSee('Recent Ended');
        $page->assertSee('Plan ended on Nov 21, 2026');
        $page->assertSee('Old Ended');
        $page->assertSee('Plan ended on Aug 1, 2026');
        $page->assertSee('No response for 3+ months');

        // Tick button marks ended_noted = true
        $this->post("/{$this->adminPath}/payments/clients/{$recentEnded->id}/ended-noted")
            ->assertRedirect("/{$this->adminPath}/payments");
        $this->assertTrue($recentEnded->fresh()->ended_noted);

        // Paying month 2 for recentEnded moves them out of Plan Ended into Renewed automatically
        $this->post("/{$this->adminPath}/payments", [
            'client_id' => $recentEnded->id,
            'month_number' => 2,
            'method' => 'paypal',
            'amount' => 60,
            'paid_on' => '2026-12-01',
        ])->assertRedirect("/{$this->adminPath}/payments");

        $afterPayment = $this->get("/{$this->adminPath}/payments");
        $afterPayment->assertOk();
        $afterPayment->assertDontSee('Plan ended on Nov 21, 2026');
        $afterPayment->assertSee('Month 2');
        $afterPayment->assertSee('Plan Sent');

        Carbon::setTestNow();
    }

    public function test_deleting_client_cascades_to_payments(): void
    {
        $client = Client::createWithNextCode([
            'full_name' => 'Cascade Target',
            'programme' => 'aesthetic',
        ]);

        $payment = Payment::create([
            'client_id' => $client->id,
            'month_number' => 1,
            'method' => 'bank_transfer',
            'reference_number' => 'REF-DEL',
            'amount' => 15000,
            'paid_on' => '2026-10-01',
        ]);

        $this->delete("/{$this->adminPath}/clients/{$client->id}", [
            'redirect' => 'payments',
        ])->assertRedirect("/{$this->adminPath}/payments");

        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
        $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
    }
}
