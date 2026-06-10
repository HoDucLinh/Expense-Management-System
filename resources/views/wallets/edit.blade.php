<x-layouts.app.sidebar title="Edit wallet">

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-xl shadow p-6">

            <h1 class="text-2xl font-bold mb-6">
                Edit Wallet
            </h1>

            <form method="POST"
                  action="{{ route('wallets.update', $wallet) }}">

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label class="block mb-2">
                        Category
                    </label>

                    <select name="category_id"
                            class="w-full border rounded-lg px-4 py-2">

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                @selected($wallet->category_id == $category->id)>

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-4">

                    <label class="block mb-2">
                        Wallet Name
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $wallet->name) }}"
                           class="w-full border rounded-lg px-4 py-2">

                </div>

                <div class="mb-4">

                    <label class="block mb-2">
                        Description
                    </label>

                    <textarea
                        name="description"
                        rows="4"
                        class="w-full border rounded-lg px-4 py-2">{{ old('description', $wallet->description) }}</textarea>

                </div>

                <div class="flex gap-3">

                    <button
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg">
                        Update
                    </button>

                    <a href="{{ route('wallets.index') }}"
                       class="px-5 py-2 bg-gray-200 rounded-lg">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app.sidebar>
