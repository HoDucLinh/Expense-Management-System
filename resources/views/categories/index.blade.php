<x-layouts.app.sidebar title="Categories">

    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold">
                Categories
            </h1>

            <p class="text-gray-500">
                Manage your categories
            </p>
        </div>

        <a href="{{ route('categories.create') }}"
           class="px-4 py-2 bg-blue-600 text-black rounded-lg hover:bg-blue-700">
            Add Category
        </a>

    </div>

    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">

            <tr>
                <th class="p-4 text-left">ID</th>
                <th class="p-4 text-left">Name</th>
                <th class="p-4 text-left">Description</th>
                <th class="p-4 text-center">Action</th>
            </tr>

            </thead>

            <tbody>

            @forelse($categories as $category)

                <tr class="border-b">

                    <td class="p-4">
                        {{ $category->id }}
                    </td>

                    <td class="p-4">
                        {{ $category->name }}
                    </td>

                    <td class="p-4">
                        {{ $category->description }}
                    </td>

                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('categories.edit', $category) }}"
                               class="px-3 py-1 bg-yellow-500 text-white rounded">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('categories.destroy', $category) }}">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete this category?')"
                                    class="px-3 py-1 bg-red-600 text-white rounded">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="4"
                        class="p-6 text-center text-gray-500">
                        No categories found.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</x-layouts.app.sidebar>
