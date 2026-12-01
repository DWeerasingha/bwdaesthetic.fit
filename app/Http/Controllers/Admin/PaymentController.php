<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $allClients = Client::with('payments')
            ->orderByDesc('id')
            ->get();

        $clientOptions = $allClients->map(fn (Client $client) => [
            'id' => $client->id,
            'code' => $client->client_code,
            'name' => $client->full_name,
            'next_month' => $client->nextUnpaidMonth(),
        ])->values();

        // 1. New Registered: paid month 1 and not registered yet
        $newRegistered = $allClients
            ->filter(fn (Client $client) => $client->status === Client::STATUS_NEW_REGISTERED
                && $client->payments->contains('month_number', 1))
            ->map(function (Client $client) {
                return (object) [
                    'client' => $client,
                    'payment' => $client->payments->firstWhere('month_number', 1),
                ];
            })
            ->values();

        // 2. Renewed: paid month 2-6 where plan_sent is false
        $renewed = Payment::with('client')
            ->where('month_number', '>=', 2)
            ->where('plan_sent', false)
            ->orderByDesc('paid_on')
            ->orderByDesc('id')
            ->get();

        // 3. Current Plan Ended: in_progress whose current month finished and next month is not paid
        $planEnded = $allClients
            ->filter(function (Client $client) use ($today) {
                if (! in_array($client->status, [Client::STATUS_IN_PROGRESS, Client::STATUS_PLAN_ENDED], true)) {
                    return false;
                }

                if ($client->current_month <= 0) {
                    return false;
                }

                $endDate = $client->computedPlanEndDate();
                if (! $endDate || $today->lt($endDate)) {
                    return false;
                }

                $nextMonthPaid = $client->payments->contains('month_number', $client->current_month + 1);

                return ! $nextMonthPaid;
            })
            ->map(function (Client $client) use ($today) {
                $endDate = $client->computedPlanEndDate();
                $overThreeMonths = $endDate->copy()->addMonths(3)->lte($today);

                return (object) [
                    'client' => $client,
                    'end_date' => $endDate,
                    'over_three_months' => $overThreeMonths,
                ];
            })
            ->sortBy('end_date')
            ->values();

        return view('admin.payments.index', [
            'clientOptions' => $clientOptions,
            'newRegistered' => $newRegistered,
            'renewed' => $renewed,
            'planEnded' => $planEnded,
            'methods' => Payment::METHODS,
            'today' => $today->toDateString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'month_number' => ['required', 'integer', 'min:1', 'max:6'],
            'method' => ['required', 'string', Rule::in(array_keys(Payment::METHODS))],
            'reference_number' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(fn () => $request->input('method') === 'bank_transfer'),
            ],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'paid_on' => ['required', 'date'],
        ], [
            'month_number.max' => 'Payments cannot go beyond month 6.',
            'reference_number.required' => 'Reference number is required for bank transfer payments.',
        ]);

        $client = Client::findOrFail($validated['client_id']);
        $monthNumber = (int) $validated['month_number'];

        if ($client->payments()->where('month_number', $monthNumber)->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'month_number' => "Month {$monthNumber} has already been paid for {$client->client_code}.",
                ]);
        }

        $expectedMonth = $client->nextUnpaidMonth();
        if ($expectedMonth === null) {
            return back()
                ->withInput()
                ->withErrors([
                    'month_number' => "All 6 months are already paid for {$client->client_code}.",
                ]);
        }

        if ($monthNumber !== $expectedMonth) {
            return back()
                ->withInput()
                ->withErrors([
                    'month_number' => "Month {$expectedMonth} must be paid first.",
                ]);
        }

        Payment::create([
            'client_id' => $client->id,
            'month_number' => $monthNumber,
            'method' => $validated['method'],
            'reference_number' => ! empty($validated['reference_number']) ? trim((string) $validated['reference_number']) : null,
            'amount' => $validated['amount'],
            'bank_name' => ! empty($validated['bank_name']) ? trim((string) $validated['bank_name']) : null,
            'paid_on' => $validated['paid_on'],
            'plan_sent' => false,
        ]);

        $updates = [
            'months_paid' => max((int) $client->months_paid, $monthNumber),
        ];

        if ($monthNumber === 1 && $client->status !== Client::STATUS_IN_PROGRESS) {
            $updates['status'] = Client::STATUS_NEW_REGISTERED;
        } elseif ($monthNumber >= 2) {
            $updates['ended_noted'] = false;
            $updates['plan_ended_at'] = null;
        }

        $client->update($updates);

        return redirect()
            ->route('admin.payments')
            ->with('status', "Month {$monthNumber} payment recorded for {$client->client_code} ({$client->full_name}).");
    }

    public function register(Request $request, Client $client): RedirectResponse
    {
        $validated = $request->validate([
            'whatsapp_number' => ['required', 'string', 'max:32'],
            'hevy_added' => ['nullable', 'boolean'],
        ]);

        $month1Payment = $client->payments()->where('month_number', 1)->firstOrFail();

        $client->update([
            'whatsapp_number' => trim($validated['whatsapp_number']),
            'hevy_added' => $request->boolean('hevy_added'),
            'status' => Client::STATUS_IN_PROGRESS,
            'current_month' => 1,
            'months_paid' => max(1, (int) $client->months_paid),
            'month_started_at' => $month1Payment->paid_on,
            'ended_noted' => false,
            'plan_ended_at' => null,
        ]);

        $month1Payment->update(['plan_sent' => true]);

        return redirect()
            ->route('admin.payments')
            ->with('status', "{$client->client_code} ({$client->full_name}) registered and moved to In Progress.");
    }

    public function markPlanSent(Payment $payment): RedirectResponse
    {
        $payment->update(['plan_sent' => true]);

        $client = $payment->client;
        $client->update([
            'status' => Client::STATUS_IN_PROGRESS,
            'current_month' => $payment->month_number,
            'months_paid' => max((int) $client->months_paid, (int) $payment->month_number),
            'month_started_at' => $payment->paid_on,
            'ended_noted' => false,
            'plan_ended_at' => null,
        ]);

        return redirect()
            ->route('admin.payments')
            ->with('status', "Month {$payment->month_number} plan marked as sent for {$client->client_code}.");
    }

    public function markEndedNoted(Client $client): RedirectResponse
    {
        $client->update([
            'ended_noted' => true,
            'plan_ended_at' => $client->computedPlanEndDate() ?? Carbon::today(),
        ]);

        return redirect()
            ->route('admin.payments')
            ->with('status', "Marked {$client->client_code} as noted.");
    }
}
