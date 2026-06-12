<x-layouts.app.sidebar title="Edit category">

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-xl shadow p-6">

            <h1 class="text-2xl font-bold mb-6">
                Edit Category
            </h1>

            <form method="POST"
                  action="{{ route('categories.update', $category) }}">

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label class="block mb-2 font-medium">
                        Name
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $category->name) }}"
                           class="w-full border rounded-lg px-4 py-2">

                    @error('name')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                    @enderror

                </div>

                <div class="mb-4">

                    <label class="block mb-2 font-medium">
                        Description
                    </label>

                    <textarea
                        name="description"
                        rows="4"
                        class="w-full border rounded-lg px-4 py-2">{{ old('description', $category->description) }}</textarea>

                </div>

                <div class="flex gap-3">

                    <button
                        class="px-5 py-2 bg-blue-600 text-black rounded-lg">
                        Update
                    </button>

                    <a href="{{ route('categories.index') }}"
                       class="px-5 py-2 bg-gray-200 rounded-lg">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app.sidebar>
