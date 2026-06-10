<x-layouts.app.sidebar title="Create transaction">

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-xl shadow p-6">

            <h1 class="text-2xl font-bold mb-6">
                Create Transaction
            </h1>

            <form method="POST"
                  action="{{ route('transactions.store') }}">

                @csrf

                <div class="mb-4">

                    <label class="block mb-2">
                        Wallet
                    </label>

                    <select name="wallet_id"
                            class="w-full border rounded-lg px-4 py-2">

                        @foreach($wallets as $wallet)

                            <option value="{{ $wallet->id }}">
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

                        <option value="income">
                            Income
                        </option>

                        <option value="expense">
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
                           class="w-full border rounded-lg px-4 py-2">

                </div>

                <div class="mb-4">

                    <label class="block mb-2">
                        Transaction Date
                    </label>

                    <input type="datetime-local"
                           name="transaction_date"
                           class="w-full border rounded-lg px-4 py-2">

                </div>

                <div class="mb-4">

                    <label class="block mb-2">
                        Note
                    </label>

                    <textarea
                        name="note"
                        rows="4"
                        class="w-full border rounded-lg px-4 py-2"></textarea>

                </div>

                <button
                    class="px-5 py-2 bg-blue-600 text-white rounded-lg">

                    Save

                </button>

            </form>

        </div>

    </div>

</x-layouts.app.sidebar>
