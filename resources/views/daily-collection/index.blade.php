<x-layouts.app title="Daily Collection">

    <div class="flex flex-col gap-5">

        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                Daily Collection
            </h1>

            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ $date->format('F j, Y') }} &middot;
                {{ number_format($payments->count()) }}
                {{ Str::plural('payment', $payments->count()) }}
            </p>
        </div>

        <!-- Date Form -->
        <form method="GET" action="{{ route('daily-collection.index') }}" class="flex items-center gap-3">

            <input type="date" name="date" id="date" value="{{ $date->toDateString() }}"
                class="rounded-lg border border-stone-300 px-3 py-2 dark:bg-stone-800 dark:border-stone-600">

            <button type="submit"
                class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                Go
            </button>

        </form>

        @error('date')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror

        <!-- Collection Table -->
        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

            <table border="1" cellpadding="8" cellspacing="0" width="100%">

                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Loan ID</th>
                        <th>Debtor</th>
                        <th>Amount</th>
                        <th>Payment Allocation</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($payments as $payment)

                        @php
                            $schedules = $payment->paidPaymentSchedules;
                            $loans = $schedules
                                ->map(fn ($allocation) => $allocation->paymentSchedule?->loan)
                                ->filter()
                                ->unique('id');
                        @endphp

                        <tr>
                            <td>{{ \Carbon\Carbon::parse($payment->paid_at)->format('g:i:s A') }}</td>

                            <td>
                                @foreach ($loans as $loan)
                                    <div>
                                        <a href="{{ route('loans.show', $loan) }}"
                                            class="text-blue-500 hover:text-blue-700">{{ $loan->id }}</a>
                                    </div>
                                @endforeach
                            </td>

                            <td>
                                @foreach ($loans as $loan)
                                    <div>{{ $loan->debtor?->fname }} {{ $loan->debtor?->lname }}</div>
                                @endforeach
                            </td>

                            <td align="right">{{ number_format((float) $payment->amount, 2) }}</td>

                            <td>
                                @foreach ($schedules as $allocation)
                                    @php($schedule = $allocation->paymentSchedule)
                                    <div>
                                        #{{ $schedule?->id }}
                                        {{ $schedule ? \Carbon\Carbon::parse($schedule->date)->format('F j, Y') : '' }}
                                        {{ number_format((float) $allocation->amount, 2) }}
                                        balance {{ number_format((float) ($schedule?->balance ?? 0), 2) }}
                                    </div>
                                @endforeach
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">No collections for this date.</td>
                        </tr>

                    @endforelse

                </tbody>

                @if ($payments->isNotEmpty())
                    <tfoot>
                        <tr>
                            <th colspan="3" align="right">Total</th>
                            <th align="right">{{ number_format((float) $total, 2) }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                @endif

            </table>

        </div>

    </div>

</x-layouts.app>