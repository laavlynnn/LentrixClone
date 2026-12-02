<x-layouts.app title="Debtors">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($debtors->total()) }} {{ Str::plural('debtor', $debtors->total()) }}
            </p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table border="1" cellpadding="8" cellspacing="0" width="100%">

        <thead>
            <tr>
                <th>Name</th>
                <th>Location</th>
                <th>Occupation</th>
                <th>Credit Limit</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($debtors as $debtor)

                <tr>
                    <td>{{ $debtor->fname }} {{ $debtor->lname }}</td>
                    <td>{{ $debtor->town}}, {{ $debtor->province}}</td>
                    <td>{{ $debtor->occupation }}</td>
                    <td>{{ number_format((float) $debtor->credit_limit, 2) }}</td>
                    <td>
                        <a href="{{ route('debtors.show', $debtor) }}" class="text-blue-500 hover:text-blue-700">View</a>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5">No debtors found.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

        </div>

        {{ $debtors->links() }}
    </div>
</x-layouts.app>