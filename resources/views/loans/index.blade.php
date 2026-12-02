<x-layouts.app title="Loans">

     <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loans</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}
            </p>
        </div>

    <form method="GET" action="{{ route('loans.index') }}">

        <label for="type">Filter Type:</label>

        <select name="type" id="type">
            <option value="">All Types</option>
            <option value="daily" @selected($selectedType === 'daily')>Daily</option>
            <option value="weekly" @selected($selectedType === 'weekly')>Weekly</option>
            <option value="monthly" @selected($selectedType === 'monthly')>Monthly</option>
        </select>

        <button type="submit">Filter</button>

        <!-- <a href="{{ route('loans.index') }}">Clear</a> -->

    </form>

    <br>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">

        <thead>
            <tr>
                <th>ID</th>
                <th>Debtor</th>
                <th>Type</th>
                <th>Terms</th>
                <th>Principal</th>
                <th>Balance</th>
                <th>#</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($loans as $loan)

                <tr>
                    <td>{{ $loan->id }}</td>

                    <td>
                        {{ $loan->debtor?->fname }}
                        {{ $loan->debtor?->lname }}
                    </td>

                    <td>{{ ucfirst($loan->type) }}</td>

                    <td>{{ $loan->terms }}</td>

                    <td>{{ number_format((float) $loan->principal, 2) }}</td>

                    <td>{{ number_format((float) $loan->balance, 2) }}</td>

                    <td>{{ $loans->firstItem() + $loop->index }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">No loans found.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <br>

    {{ $loans->links('pagination::simple-tailwind') }}

</x-layouts.app>