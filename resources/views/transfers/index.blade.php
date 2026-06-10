<x-layouts.app.sidebar title="Transfers">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-2xl font-bold">
                Transfers
            </h1>

            <p class="text-gray-500">
                Transfer money between wallets
            </p>
        </div>

        <a href="{{ route('transfers.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg">
            New Transfer
        </a>

    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">

            <tr>

                <th class="p-4 text-left">
                    Date
                </th>

                <th class="p-4 text-left">
                    From Wallet
                </th>

                <th class="p-4 text-left">
                    To Wallet
                </th>

                <th class="p-4 text-left">
                    Amount
                </th>

                <th class="p-4 text-left">
                    Note
                </th>

            </tr>

            </thead>

            <tbody>

            @forelse($transfers as $transfer)

                <tr class="border-b">

                    <td class="p-4">
                        {{ $transfer->transfer_date }}
                    </td>

                    <td class="p-4">
                        {{ $transfer->fromWallet->name }}
                    </td>

                    <td class="p-4">
                        {{ $transfer->toWallet->name }}
                    </td>

                    <td class="p-4 font-semibold">
                        {{ number_format($transfer->amount) }}
                    </td>

                    <td class="p-4">
                        {{ $transfer->note }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5"
                        class="p-6 text-center text-gray-500">

                        No transfer records found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</x-layouts.app.sidebar>
