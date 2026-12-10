<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\FinancialRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FinancialController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $year = $request->query('year', now()->year);

        // Get donations marked as success for this year
        $donations = Donation::where('status', 'success')
            ->whereYear('created_at', $year)
            ->get();

        // Get manual financial records
        $records = FinancialRecord::whereYear('record_date', $year)->get();

        // Combine income from both sources
        $donationIncome = $donations->sum('amount');
        $manualIncome = $records->where('type', 'income')->sum('amount');
        $totalIncome = $donationIncome + $manualIncome;

        $totalExpenses = $records->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpenses;

        // Income by category
        $incomeByCategory = [];
        foreach ($donations as $d) {
            $cat = $d->type;
            $incomeByCategory[$cat] = ($incomeByCategory[$cat] ?? 0) + $d->amount;
        }
        foreach ($records->where('type', 'income') as $r) {
            $incomeByCategory[$r->category] = ($incomeByCategory[$r->category] ?? 0) + $r->amount;
        }

        // Expenses by category
        $expensesByCategory = $records->where('type', 'expense')
            ->groupBy('category')
            ->map(fn($group) => $group->sum('amount'))
            ->toArray();

        // Monthly data
        $monthlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyIncome = $donations->filter(fn($d) => $d->created_at->month === $m)->sum('amount')
                + $records->where('type', 'income')->filter(fn($r) => $r->record_date->month === $m)->sum('amount');
            $monthlyExpense = $records->where('type', 'expense')->filter(fn($r) => $r->record_date->month === $m)->sum('amount');

            $monthlyData[] = [
                'month' => $m,
                'income' => (float) $monthlyIncome,
                'expense' => (float) $monthlyExpense,
            ];
        }

        return response()->json([
            'year' => (int) $year,
            'total_income' => (float) $totalIncome,
            'total_expenses' => (float) $totalExpenses,
            'balance' => (float) $balance,
            'income_by_category' => $incomeByCategory,
            'expenses_by_category' => $expensesByCategory,
            'monthly_data' => $monthlyData,
        ]);
    }

    public function recent(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 15), 50);

        // Get donations as "income" entries
        $donations = Donation::where('status', 'success')
            ->latest('created_at')
            ->take(50)
            ->get()
            ->map(fn($d) => [
                'id' => 'donation-' . $d->id,
                'type' => 'income',
                'category' => $d->type,
                'description' => 'From ' . ($d->name ?? 'Anonymous'),
                'amount' => (float) $d->amount,
                'record_date' => $d->created_at->toIso8601String(),
            ]);

        // Get manual records
        $records = FinancialRecord::latest('record_date')
            ->take(50)
            ->get()
            ->map(fn($r) => [
                'id' => 'record-' . $r->id,
                'type' => $r->type,
                'category' => $r->category,
                'description' => $r->description,
                'amount' => (float) $r->amount,
                'record_date' => $r->record_date->toIso8601String(),
            ]);

        // Merge and sort by date
        $all = $donations->concat($records)->sortByDesc('record_date')->values();

        // Manual pagination
        $page = (int) $request->query('page', 1);
        $total = $all->count();
        $items = $all->slice(($page - 1) * $perPage, $perPage)->values();

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            ['path' => $request->url()]
        );

        return response()->json($paginator);
    }
}
