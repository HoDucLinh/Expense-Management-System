<x-layouts.app.sidebar title="Transactions">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-2xl font-bold">
                Transactions
            </h1>

            <p class="text-gray-500">
                Manage income and expense transactions
            </p>
        </div>

        <a href="{{ route('transactions.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg">
            Add Transaction
        </a>

    </div>

    <div class="bg-white rounded-xl shadow p-4 mb-6">

        <form method="GET"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <select name="wallet_id"
                    class="border rounded-lg px-3 py-2">

                <option value="">
                    All Wallets
                </option>

                @foreach($wallets as $wallet)

                    <option value="{{ $wallet->id }}">
                        {{ $wallet->name }}
                    </option>

                @endforeach

            </select>

            <select name="type"
                    class="border rounded-lg px-3 py-2">

                <option value="">
                    All Types
                </option>

                <option value="income">
                    Income
                </option>

                <option value="expense">
                    Expense
                </option>

            </select>

            <input type="date"
                   name="from_date"
                   class="border rounded-lg px-3 py-2">

            <input type="date"
                   name="to_date"
                   class="border rounded-lg px-3 py-2">

        </form>

    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">

            <tr>

                <th class="p-4 text-left">
                    Date
                </th>

                <th class="p-4 text-left">
                    Wallet
                </th>

                <th class="p-4 text-left">
                    Type
                </th>

                <th class="p-4 text-left">
                    Amount
                </th>

                <th class="p-4 text-left">
                    Note
                </th>

                <th class="p-4 text-center">
                    Action
                </th>

            </tr>

            </thead>

            <tbody>

            @forelse($transactions as $transaction)

                <tr class="border-b">

                    <td class="p-4">
                        {{ $transaction->transaction_date }}
                    </td>

                    <td class="p-4">
                        {{ $transaction->wallet->name }}
                    </td>

                    <td class="p-4">

                        @if($transaction->type == 'income')

                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded">
                            Income
                        </span>

                        @else

                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded">
                            Expense
                        </span>

                        @endif

                    </td>

                    <td class="p-4 font-semibold">
                        {{ number_format($transaction->amount) }}
                    </td>

                    <td class="p-4">
                        {{ $transaction->note }}
                    </td>

                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('transactions.edit',$transaction) }}"
                               class="px-3 py-1 bg-yellow-500 text-white rounded">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('transactions.destroy',$transaction) }}">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete transaction?')"
                                    class="px-3 py-1 bg-red-600 text-white rounded">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6"
                        class="text-center p-6 text-gray-500">

                        No transactions found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</x-layouts.app.sidebar>
