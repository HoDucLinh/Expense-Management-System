<x-layouts.app.sidebar title="Dashboard">

    <div class="mb-8">

        <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">
            Dashboard
        </h1>

        <p class="text-zinc-500 dark:text-zinc-400">
            Expense Management Overview
        </p>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <div class="bg-white dark:bg-zinc-900 rounded-xl shadow p-6">

            <p class="text-sm text-zinc-500">
                Total Income
            </p>

            <h3 class="text-3xl font-bold text-green-600 mt-2">
                {{ number_format($totalIncome) }}
            </h3>

        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-xl shadow p-6">

            <p class="text-sm text-zinc-500">
                Total Expense
            </p>

            <h3 class="text-3xl font-bold text-red-600 mt-2">
                {{ number_format($totalExpense) }}
            </h3>

        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-xl shadow p-6">

            <p class="text-sm text-zinc-500">
                Net Balance
            </p>

            <h3 class="text-3xl font-bold text-blue-600 mt-2">
                {{ number_format($balance) }}
            </h3>

        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-xl shadow p-6">

            <p class="text-sm text-zinc-500">
                Total Transactions
            </p>

            <h3 class="text-3xl font-bold mt-2 text-zinc-900 dark:text-white">
                {{ $transactionCount }}
            </h3>

        </div>

    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-xl shadow overflow-hidden">

        <div class="px-6 py-4 border-b border-zinc-200 dark:border-zinc-700">

            <h2 class="font-semibold text-lg text-zinc-900 dark:text-white">
                Latest Transactions
            </h2>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-zinc-100 dark:bg-zinc-800">

                <tr>

                    <th class="px-6 py-3 text-left text-sm font-semibold">
                        Date
                    </th>

                    <th class="px-6 py-3 text-left text-sm font-semibold">
                        Wallet
                    </th>

                    <th class="px-6 py-3 text-left text-sm font-semibold">
                        Type
                    </th>

                    <th class="px-6 py-3 text-left text-sm font-semibold">
                        Amount
                    </th>

                </tr>

                </thead>

                <tbody>

                @forelse($latestTransactions as $transaction)

                    <tr class="border-t border-zinc-200 dark:border-zinc-700">

                        <td class="px-6 py-4">
                            {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $transaction->wallet->name }}
                        </td>

                        <td class="px-6 py-4">

                            @if($transaction->type === 'income')

                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                                    Income
                                </span>

                            @else

                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">
                                    Expense
                                </span>

                            @endif

                        </td>

                        <td class="px-6 py-4 font-semibold">
                            {{ number_format($transaction->amount) }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="text-center py-8 text-zinc-500">

                            No transactions found

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.app.sidebar>
