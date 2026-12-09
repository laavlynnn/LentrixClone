<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DailyCollectionControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_it_lists_payments_collected_on_the_chosen_date(): void
    {
        $this->withoutVite();
        $this->insertCollection('2026-06-05 09:05:55', 12345001);
        $this->insertCollection('2026-06-06 10:00:00', 12345002);

        $this->get(route('daily-collection.index', ['date' => '2026-06-05']))
            ->assertOk()
            ->assertSeeText('9:05:55 AM')
            ->assertSeeText('Jose Matalo')
            ->assertSeeText('5,000.00')
            ->assertSeeText('June 5, 2026')
            ->assertSeeText('balance 1,300.00')
            ->assertDontSeeText('10:00:00 AM');
    }

    public function test_it_shows_an_empty_state_when_nothing_was_collected(): void
    {
        $this->withoutVite();

        $this->get(route('daily-collection.index', ['date' => '2026-06-05']))
            ->assertOk()
            ->assertSeeText('No collections for this date.');
    }

    public function test_it_rejects_an_invalid_date(): void
    {
        $this->get(route('daily-collection.index', ['date' => 'not-a-date']))
            ->assertSessionHasErrors('date');
    }

    private function insertCollection(string $paidAt, int $receiptNo): void
    {
        $debtorId = DB::table('debtors')->insertGetId([
            'fname' => 'Jose', 'lname' => 'Matalo', 'barangay' => 'Poblacion',
            'town' => 'Dauis', 'province' => 'Bohol',
            'email' => "jose{$receiptNo}@example.test", 'cell_no' => '09000000001',
            'reference' => 'Leo Reyes', 'reference_no' => '09000000002',
            'occupation' => 'Teacher', 'credit_limit' => 30000,
        ]);

        $loanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId, 'type' => 'monthly', 'principal' => 10000,
            'terms' => 5, 'interest_rate' => 12, 'start_date' => '2026-06-05',
            'end_date' => '2026-11-05', 'status' => 'approved', 'release_date' => '2026-06-05',
        ]);

        $scheduleId = DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId, 'date' => '2026-06-05', 'payable' => 3400,
            'principal' => 3000, 'interest' => 400, 'balance' => 1300,
        ]);

        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => $receiptNo, 'paid_at' => $paidAt, 'method' => 'cash',
            'amount' => 5000, 'payor' => 'Jose Matalo',
        ]);

        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId, 'payment_schedule_id' => $scheduleId,
            'amount' => 2100, 'principal' => 1800, 'interest' => 300,
        ]);
    }
}