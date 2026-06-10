<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalIncome = Transaction::query()
            ->where('type', 'income')
            ->sum('amount');

        $totalExpense = Transaction::query()
            ->where('type', 'expense')
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        $transactionCount = Transaction::count();

        $latestTransactions = Transaction::query()
            ->with('wallet')
            ->latest('transaction_date')
            ->limit(10)
            ->get();

        return view(
            'dashboard',
            compact(
                'totalIncome',
                'totalExpense',
                'balance',
                'transactionCount',
                'latestTransactions'
            )
        );
    }
}
