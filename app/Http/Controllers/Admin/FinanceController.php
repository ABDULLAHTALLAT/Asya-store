<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Services\Finance;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class FinanceController extends Controller
{
    // Expenses list + form.
    public function expenses(Request $request)
    {
        $from = $this->date($request->query('from'), today()->startOfMonth());
        $to = $this->date($request->query('to'), today());
        $rows = Expense::whereBetween('spent_on', [$from->toDateString(), $to->toDateString()])->orderByDesc('spent_on')->orderByDesc('id')->get();

        return view('admin.expenses', [
            'rows' => $rows, 'from' => $from, 'to' => $to, 'total' => $rows->sum('amount'),
            'byCategory' => $rows->groupBy('category')->map->sum('amount')->sortDesc(),
        ]);
    }

    public function storeExpense(Request $request)
    {
        Expense::create($request->validate([
            'title' => 'required|string|max:150',
            'category' => ['required', Rule::in(array_keys(Expense::CATEGORIES))],
            'amount' => 'required|numeric|gt:0|max:100000000',
            'spent_on' => 'required|date',
        ]));

        return back()->with('ok', 'تم تسجيل المصروف');
    }

    public function destroyExpense(Expense $expense)
    {
        $expense->delete();

        return back()->with('ok', 'تم حذف المصروف');
    }

    // Profit & loss for any period, plus per-product profit.
    public function report(Request $request)
    {
        $from = $this->date($request->query('from'), today()->startOfMonth());
        $to = $this->date($request->query('to'), today());
        if ($to->lt($from)) {
            [$from, $to] = [$to, $from];
        }

        $orders = Order::where('status', 'confirmed')->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])->get();
        $perProduct = $orders->groupBy('product_name')->map(fn ($g) => [
            'pieces' => $g->sum('quantity'), 'revenue' => $g->sum('price'), 'cost' => $g->sum('cost'),
            'profit' => $g->sum('price') - $g->sum('cost'),
            'margin' => $g->sum('price') > 0 ? round(($g->sum('price') - $g->sum('cost')) / $g->sum('price') * 100, 1) : null,
        ])->sortByDesc('profit');

        $summary = Finance::period($from, $to);
        $expenseRows = Expense::whereBetween('spent_on', [$from->toDateString(), $to->toDateString()])->get()->groupBy('category')->map->sum('amount')->sortDesc();
        $avgProfit = $summary['pieces'] ? $summary['gross'] / $summary['pieces'] : 0;

        return view('admin.report', [
            'from' => $from, 'to' => $to, 's' => $summary, 'perProduct' => $perProduct, 'expenseRows' => $expenseRows,
            'months' => Finance::months(12),
            'breakEven' => Finance::breakEven($summary['expenses'], $avgProfit),
            'avgProfit' => round($avgProfit, 2),
        ]);
    }

    // Pricing calculator (the maths runs in the browser) with the real materials as shortcuts.
    public function calculator()
    {
        return view('admin.calculator', [
            'materials' => Material::orderBy('type')->orderBy('name')->get(['id', 'name', 'type', 'unit', 'cost']),
            'monthlyExpenses' => (float) Expense::whereBetween('spent_on', [today()->startOfMonth()->toDateString(), today()->toDateString()])->sum('amount'),
        ]);
    }

    private function date(?string $value, Carbon $default): Carbon
    {
        try {
            return $value ? Carbon::parse($value) : $default;
        } catch (\Throwable) {
            return $default;
        }
    }
}
