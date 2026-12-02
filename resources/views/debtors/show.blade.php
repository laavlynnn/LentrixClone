<x-layouts.app title="View Debtor">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors Details</h1>

    <p class="mt-2">
        <a href="{{ route('debtors.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Debtors</a>
    </p>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Debtor Info</h2>
            <hr>

            <table cellpadding="6" cellspacing="0">
                <tbody>
                    <tr>
                        <th align="left">Name</th>
                        <td>{{ $debtor->fname }} {{ $debtor->lname }}</td>
                    </tr>
                    <tr>
                        <th align="left">Address</th>
                        <td>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</td>
                    </tr>
                    <tr>
                        <th align="left">Email</th>
                        <td>{{ $debtor->email }}</td>
                    </tr>
                    <tr>
                        <th align="left">Cell No.</th>
                        <td>{{ $debtor->cell_no }}</td>
                    </tr>
                    <tr>
                        <th align="left">Occupation</th>
                        <td>{{ $debtor->occupation }}</td>
                    </tr>
                    <tr>
                        <th align="left">Credit Limit</th>
                        <td>{{ number_format((float) $debtor->credit_limit, 2) }}</td>
                    </tr>
                    <tr>
                        <th align="left">Reference</th>
                        <td>{{ $debtor->reference }}</td>
                    </tr>
                    <tr>
                        <th align="left">Reference No.</th>
                        <td>{{ $debtor->reference_no }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div>
            <h2 class="text-xl font-semibold">Loans</h2>
            <hr>

            <table border="1" cellpadding="8" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Terms</th>
                        <th>Principal</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($debtor->loans as $loan)
                        <tr>
                            <td>{{ $loan->id }}</td>
                            <td>{{ ucfirst($loan->type) }}</td>
                            <td>{{ $loan->terms }}</td>
                            <td>{{ number_format((float) $loan->principal, 2) }}</td>
                            <td>{{ number_format((float) $loan->balance, 2) }}</td>
                            <td>{{ ucfirst($loan->status) }}</td>
                            <td>
                                <a href="{{ route('loans.show', $loan) }}" class="text-blue-500 hover:text-blue-700">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No loans found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-layouts.app>