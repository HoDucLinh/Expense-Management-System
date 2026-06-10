<x-layouts.app.sidebar title="Edit transaction">

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-xl shadow p-6">

            <h1 class="text-2xl font-bold mb-6">
                Edit Transaction
            </h1>

            <form method="POST"
                  action="{{ route('transactions.update',$transaction) }}">

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label class="block mb-2">
                        Wallet
                    </label>

                    <select name="wallet_id"
                            class="w-full border rounded-lg px-4 py-2">

                        @foreach($wallets as $wallet)

                            <option
                                value="{{ $wallet->id }}"
                                @selected($transaction->wallet_id == $wallet->id)>

                                {{ $wallet->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-4">

                    <label class="block mb-2">
                        Type
                    </label>

                    <select name="type"
                            class="w-full border rounded-lg px-4 py-2">

                        <option value="income"
                            @selected($transaction->type == 'income')>
                            Income
                        </option>

                        <option value="expense"
                            @selected($transaction->type == 'expense')>
                            Expense
                        </option>

                    </select>

                </div>

                <div class="mb-4">

                    <label class="block mb-2">
                        Amount
                    </label>

                    <input type="number"
                           step="0.01"
                           name="amount"
                           value="{{ $transaction->amount }}"
                           class="w-full border rounded-lg px-4 py-2">

                </div>

                <div class="mb-4">

                    <label class="block mb-2">
                        Note
                    </label>

                    <textarea
                        name="note"
                        rows="4"
                        class="w-full border rounded-lg px-4 py-2">{{ $transaction->note }}</textarea>

                </div>

                <button
                    class="px-5 py-2 bg-blue-600 text-white rounded-lg">

                    Update

                </button>

            </form>

        </div>

    </div>

</x-layouts.app.sidebar>
