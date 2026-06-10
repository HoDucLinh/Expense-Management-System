<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index()
    {
        $transfers = Transfer::query()
            ->with([
                'fromWallet',
                'toWallet'
            ])
            ->latest('transfer_date')
            ->paginate(15);

        return view(
            'transfers.index',
            compact('transfers')
        );
    }

    public function create()
    {
        $wallets = Wallet::all();

        return view(
            'transfers.create',
            compact('wallets')
        );
    }

    public function store(
        StoreTransferRequest $request
    ) {
        Transfer::create([
            ...$request->validated(),
            'user_id' => auth()->id()
        ]);

        return redirect()
            ->route('transfers.index')
            ->with(
                'success',
                'Transfer created successfully'
            );
    }

    public function destroy(
        Transfer $transfer
    ) {
        $transfer->delete();

        return redirect()
            ->route('transfers.index')
            ->with(
                'success',
                'Transfer deleted successfully'
            );
    }
}
