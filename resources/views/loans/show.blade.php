<x-layouts.app title="View Loan">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loan Details</h1>

    <p class="mt-2">
        <a href="{{ route('loans.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Loans</a>
    </p>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Loan Info</h2>
            <hr>

            <table cellpadding="6" cellspacing="0">
                <tbody>
                    <tr>
                        <th align="left">Loan ID</th>
                        <td>{{ $loan->id }}</td>
                    </tr>
                    <tr>
                        <th align="left">Debtor</th>
                        <td>
                            @if ($loan->debtor)
                                <a href="{{ route('debtors.show', $loan->debtor) }}" class="text-blue-500 hover:text-blue-700">
                                    {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
                                </a>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th align="left">Type</th>
                        <td>{{ ucfirst($loan->type) }}</td>
                    </tr>
                    <tr>
                        <th align="left">Status</th>
                        <td>{{ ucfirst($loan->status) }}</td>
                    </tr>
                    <tr>
                        <th align="left">Principal</th>
                        <td>{{ number_format((float) $loan->principal, 2) }}</td>
                    </tr>
                    <tr>
                        <th align="left">Balance</th>
                        <td>{{ number_format((float) $loan->balance, 2) }}</td>
                    </tr>
                    <tr>
                        <th align="left">Terms</th>
                        <td>{{ $loan->terms }}</td>
                    </tr>
                    <tr>
                        <th align="left">Interest Rate</th>
                        <td>{{ $loan->interest_rate }}%</td>
                    </tr>
                    <tr>
                        <th align="left">Release Date</th>
                        <td>{{ $loan->release_date }}</td>
                    </tr>
                    <tr>
                        <th align="left">Start Date</th>
                        <td>{{ $loan->start_date }}</td>
                    </tr>
                    <tr>
                        <th align="left">End Date</th>
                        <td>{{ $loan->end_date }}</td>
                    </tr>
                    <tr>
                        <th align="left">Remarks</th>
                        <td>{{ $loan->remarks }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div>
            <h2 class="text-xl font-semibold">Payment Schedule</h2>
            <hr>

            <table border="1" cellpadding="8" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Payable</th>
                        <th>Principal</th>
                        <th>Interest</th>
                        <th>Balance</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($loan->paymentSchedules as $schedule)
                        <tr>
                            <td>{{ $schedule->date }}</td>
                            <td>{{ number_format((float) $schedule->payable, 2) }}</td>
                            <td>{{ number_format((float) $schedule->principal, 2) }}</td>
                            <td>{{ number_format((float) $schedule->interest, 2) }}</td>
                            <td>{{ number_format((float) $schedule->balance, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No payment schedule found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-layouts.app>