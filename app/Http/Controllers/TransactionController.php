<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::query()
            ->with('wallet')
            ->where(
                'user_id',
                auth()->id()
            )
            ->latest('transaction_date')
            ->paginate(15);

        $wallets = Wallet::query()
            ->with('category')
            ->whereHas('category', function ($query) {
                $query->where(
                    'user_id',
                    auth()->id()
                );
            })
            ->get();

        return view(
            'transactions.index',
            compact(
                'transactions',
                'wallets'
            )
        );
    }

    public function create()
    {
        $wallets = Wallet::query()
            ->with('category')
            ->whereHas('category', function ($query) {
                $query->where(
                    'user_id',
                    auth()->id()
                );
            })
            ->get();

        return view(
            'transactions.create',
            compact('wallets')
        );
    }

    public function store(
        StoreTransactionRequest $request
    ) {
        Transaction::create([
            ...$request->validated(),
            'user_id' => auth()->id()
        ]);

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaction created successfully.'
            );
    }

    public function edit(
        Transaction $transaction
    ) {
        abort_if(
            $transaction->user_id !== auth()->id(),
            403
        );

        $wallets = Wallet::query()
            ->with('category')
            ->whereHas('category', function ($query) {
                $query->where(
                    'user_id',
                    auth()->id()
                );
            })
            ->get();

        return view(
            'transactions.edit',
            compact(
                'transaction',
                'wallets'
            )
        );
    }

    public function update(
        UpdateTransactionRequest $request,
        Transaction $transaction
    ) {
        abort_if(
            $transaction->user_id !== auth()->id(),
            403
        );

        $transaction->update(
            $request->validated()
        );

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaction updated successfully.'
            );
    }

    public function destroy(
        Transaction $transaction
    ) {
        abort_if(
            $transaction->user_id !== auth()->id(),
            403
        );

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaction deleted successfully.'
            );
    }
}
