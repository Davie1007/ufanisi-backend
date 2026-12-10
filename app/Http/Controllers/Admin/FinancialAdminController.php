<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\FinancialRecord;
use Illuminate\Http\Request;

class FinancialAdminController extends Controller
{
    public function index()
    {
        // 1. Manual financial records (manual income + all expenses)
        $records = FinancialRecord::latest('record_date')->paginate(20);

        // 2. Successful donations (auto income)
        $donations = Donation::where('status', 'success')
            ->latest('created_at')
            ->take(50)
            ->get();

        // 3. Compute summary
        $donationIncome = Donation::where('status', 'success')->sum('amount');
        $manualIncome = FinancialRecord::where('type', 'income')->sum('amount');
        $totalExpenses = FinancialRecord::where('type', 'expense')->sum('amount');

        $summary = [
            'income' => $donationIncome + $manualIncome,
            'expense' => $totalExpenses,
            'balance' => ($donationIncome + $manualIncome) - $totalExpenses,
            'donation_income' => $donationIncome,
            'manual_income' => $manualIncome,
        ];

        return view('admin.financials.index', compact('records', 'donations', 'summary'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:1',
            'record_date' => 'required|date',
        ]);

        FinancialRecord::create($validated);
        return back()->with('success', 'Record added.');
    }

    public function destroy($id)
    {
        FinancialRecord::findOrFail($id)->delete();
        return back()->with('success', 'Record deleted.');
    }
}
