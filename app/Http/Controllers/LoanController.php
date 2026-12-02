<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'in:daily,weekly,monthly'],
        ]);

        $loans = Loan::query()
            ->with(['debtor', 'paymentSchedules'])
            ->when(
                $validated['type'] ?? null,
                fn ($query, $type) => $query->where('type', $type)
            )
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'selectedType' => $validated['type'] ?? '',
        ]);
    }

    public function show(Loan $loan): View
    {
        $loan->load([
            'debtor',
            'paymentSchedules' => fn ($query) => $query->orderBy('date')->orderBy('id'),
        ]);

        return view('loans.show', ['loan' => $loan]);
    }
}