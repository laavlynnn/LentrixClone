
<x-layouts.app title="Loans">

    <div class="flex flex-col gap-5">

        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                Loans
            </h1>

            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($loans->total()) }}
                {{ Str::plural('loan', $loans->total()) }}
            </p>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('loans.index') }}" class="flex items-center gap-3">

            <label for="type">Filter Type:</label>

            <select name="type" id="type"
                class="rounded-lg border border-stone-300 px-3 py-2 dark:bg-stone-800 dark:border-stone-600">

                <option value="">All Types</option>
                <option value="daily" @selected($selectedType === 'daily')>Daily</option>
                <option value="weekly" @selected($selectedType === 'weekly')>Weekly</option>
                <option value="monthly" @selected($selectedType === 'monthly')>Monthly</option>

            </select>

            <button type="submit"
                class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                Filter
            </button>

        </form>

        <!-- Loans Table -->
        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

            <table border="1" cellpadding="8" cellspacing="0" width="100%">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Debtor</th>
                        <th>Type</th>
                        <th>Terms</th>
                        <th>Principal</th>
                        <th>Balance</th>
                        <th>Actions</th>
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

                            <td>
                                {{ number_format((float) $loan->principal, 2) }}
                            </td>

                            <td>
                                {{ number_format((float) $loan->balance, 2) }}
                            </td>

                            <td>
                                <a href="{{ route('loans.show', $loan) }}"
                                    class="text-blue-500 hover:text-blue-700">
                                    View
                                </a>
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

        <!-- Pagination -->
        <div>
            {{ $loans->withQueryString()->links() }}
        </div>

    </div>

</x-layouts.app>
