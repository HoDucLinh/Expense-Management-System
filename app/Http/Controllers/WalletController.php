<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Wallet;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index()
    {
        $wallets = Wallet::query()
            ->with('category')
            ->whereHas('category', function ($query) {
                $query->where(
                    'user_id',
                    auth()->id()
                );
            })
            ->latest()
            ->get();

        return view(
            'wallets.index',
            compact('wallets')
        );
    }

    public function create()
    {
        $categories = Category::query()
            ->where(
                'user_id',
                auth()->id()
            )
            ->get();

        return view(
            'wallets.create',
            compact('categories')
        );
    }

    public function store(
        StoreWalletRequest $request
    ) {
        Wallet::create(
            $request->validated()
        );

        return redirect()
            ->route('wallets.index')
            ->with(
                'success',
                'Wallet created successfully.'
            );
    }

    public function edit(
        Wallet $wallet
    ) {
        $categories = Category::query()
            ->where(
                'user_id',
                auth()->id()
            )
            ->get();

        return view(
            'wallets.edit',
            compact(
                'wallet',
                'categories'
            )
        );
    }

    public function update(
        UpdateWalletRequest $request,
        Wallet $wallet
    ) {
        $wallet->update(
            $request->validated()
        );

        return redirect()
            ->route('wallets.index')
            ->with(
                'success',
                'Wallet updated successfully.'
            );
    }

    public function destroy(
        Wallet $wallet
    ) {
        $wallet->delete();

        return redirect()
            ->route('wallets.index')
            ->with(
                'success',
                'Wallet deleted successfully.'
            );
    }
}
