<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Order;
use Illuminate\Support\Carbon;

// Profit and loss maths in one place, so the dashboard and the report always agree.
class Finance
{
    // Totals for a date range: revenue - cost of goods = gross profit; minus expenses = net profit.
    public static function period(Carbon $from, Carbon $to): array
    {
        $orders = Order::where('status', 'confirmed')->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);
        $revenue = (float) (clone $orders)->sum('price');
        $cogs = (float) (clone $orders)->sum('cost');
        $expenses = (float) Expense::whereBetween('spent_on', [$from->toDateString(), $to->toDateString()])->sum('amount');
        $gross = $revenue - $cogs;
        $net = $gross - $expenses;
        $count = (clone $orders)->count();

        return [
            'revenue' => round($revenue, 2),
            'cogs' => round($cogs, 2),
            'gross' => round($gross, 2),
            'expenses' => round($expenses, 2),
            'net' => round($net, 2),
            'orders' => $count,
            'pieces' => (int) (clone $orders)->sum('quantity'),
            'average' => $count ? round($revenue / $count, 2) : 0.0,
            'gross_margin' => $revenue > 0 ? round($gross / $revenue * 100, 1) : null,
            'net_margin' => $revenue > 0 ? round($net / $revenue * 100, 1) : null,
        ];
    }

    // One row per month for the last $n months (oldest first).
    public static function months(int $n = 12): array
    {
        $rows = [];
        for ($i = $n - 1; $i >= 0; $i--) {
            $m = today()->startOfMonth()->subMonths($i);
            $rows[] = ['label' => $m->format('Y/m')] + self::period($m, $m->copy()->endOfMonth());
        }

        return $rows;
    }

    // Break-even: how many pieces must be sold to cover the expenses, given profit per piece.
    public static function breakEven(float $expenses, float $profitPerPiece): ?int
    {
        return $profitPerPiece > 0 ? (int) ceil($expenses / $profitPerPiece) : null;
    }
}
