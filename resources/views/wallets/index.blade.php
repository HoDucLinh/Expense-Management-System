<x-layouts.app.sidebar title="Wallets">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-2xl font-bold">
                Wallets
            </h1>

            <p class="text-gray-500">
                Manage your wallets
            </p>
        </div>

        <a href="{{ route('wallets.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg">
            Add Wallet
        </a>

    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">

            <tr>
                <th class="p-4 text-left">ID</th>
                <th class="p-4 text-left">Category</th>
                <th class="p-4 text-left">Wallet Name</th>
                <th class="p-4 text-left">Description</th>
                <th class="p-4 text-center">Action</th>
            </tr>

            </thead>

            <tbody>

            @forelse($wallets as $wallet)

                <tr class="border-b">

                    <td class="p-4">
                        {{ $wallet->id }}
                    </td>

                    <td class="p-4">
                        {{ $wallet->category->name }}
                    </td>

                    <td class="p-4">
                        {{ $wallet->name }}
                    </td>

                    <td class="p-4">
                        {{ $wallet->description }}
                    </td>

                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('wallets.edit', $wallet) }}"
                               class="px-3 py-1 bg-yellow-500 text-white rounded">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('wallets.destroy', $wallet) }}">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete this wallet?')"
                                    class="px-3 py-1 bg-red-600 text-white rounded">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5"
                        class="p-6 text-center text-gray-500">

                        No wallets found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</x-layouts.app.sidebar>
