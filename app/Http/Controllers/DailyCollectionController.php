<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DailyCollectionController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $date = CarbonImmutable::parse(
            $validated['date'] ?? CarbonImmutable::now('Asia/Manila')->toDateString()
        );

        $payments = Payment::query()
            ->with('paidPaymentSchedules.paymentSchedule.loan.debtor')
            ->whereBetween('paid_at', [$date->startOfDay(), $date->endOfDay()])
            ->orderBy('paid_at')
            ->orderBy('id')
            ->get();

        return view('daily-collection.index', [
            'payments' => $payments,
            'date' => $date,
            'total' => $payments->sum('amount'),
        ]);
    }
}