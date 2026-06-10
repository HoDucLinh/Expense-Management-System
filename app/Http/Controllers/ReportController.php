<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalIncome = Transaction::query()
            ->where('type', 'income')
            ->sum('amount');

        $totalExpense = Transaction::query()
            ->where('type', 'expense')
            ->sum('amount');

        $walletReports = Transaction::query()
            ->join(
                'wallets',
                'transactions.wallet_id',
                '=',
                'wallets.id'
            )
            ->select(
                'wallets.name as wallet_name',
                DB::raw('SUM(amount) as total')
            )
            ->groupBy(
                'wallets.id',
                'wallets.name'
            )
            ->get();

        return view(
            'reports.index',
            compact(
                'totalIncome',
                'totalExpense',
                'walletReports'
            )
        );
    }
}
