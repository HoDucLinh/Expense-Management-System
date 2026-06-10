<x-layouts.app.sidebar title="Reports">

    <div class="mb-6">

        <h1 class="text-2xl font-bold">
            Reports
        </h1>

        <p class="text-gray-500">
            Financial overview
        </p>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-gray-500">
                Total Income
            </h3>

            <p class="text-3xl font-bold text-green-600 mt-2">
                {{ number_format($totalIncome) }}
            </p>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-gray-500">
                Total Expense
            </h3>

            <p class="text-3xl font-bold text-red-600 mt-2">
                {{ number_format($totalExpense) }}
            </p>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-gray-500">
                Net Balance
            </h3>

            <p class="text-3xl font-bold text-blue-600 mt-2">
                {{ number_format($totalIncome - $totalExpense) }}
            </p>

        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6 mt-6">

        <h2 class="text-lg font-semibold mb-4">
            Expense By Wallet
        </h2>

        <table class="w-full">

            <thead>

            <tr class="border-b">

                <th class="p-3 text-left">
                    Wallet
                </th>

                <th class="p-3 text-left">
                    Total
                </th>

            </tr>

            </thead>

            <tbody>

            @foreach($walletReports as $report)

                <tr class="border-b">

                    <td class="p-3">
                        {{ $report->wallet_name }}
                    </td>

                    <td class="p-3">
                        {{ number_format($report->total) }}
                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</x-layouts.app.sidebar>
