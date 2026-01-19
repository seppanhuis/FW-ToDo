<x-layouts.app :title="__('Todo aanmaken')">
    <div class="max-w-2xl mx-auto bg-white dark:bg-zinc-900 p-6 rounded-lg shadow">
        <h1 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">
            Nieuwe Todo
        </h1>

        <form method="POST" action="{{ route('todo.store') }}" class="space-y-4">
            @csrf

            <!-- Titel -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Titel
                </label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    class="mt-1 block w-full rounded-md border-2 border-gray-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                    required
                >
                @error('title')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Beschrijving -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Beschrijving
                </label>
                <textarea
                    name="description"
                    rows="4"
                    class="mt-1 block w-full rounded-md border-2 border-gray-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                >{{ old('description') }}</textarea>
            </div>

            <!-- Categorie -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Categorie
                </label>
                <select
                    name="category_id"
                    class="mt-1 block w-full rounded-md border-2 border-gray-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                >
                    <option value="">Geen categorie</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Status
                </label>
                <select
                    name="status"
                    class="mt-1 block w-full rounded-md border-2 border-gray-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                >
                    <option value="Todo">Todo</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Done">Done</option>
                </select>
            </div>

            <!-- Acties -->
            <div class="flex justify-end gap-2">
                <a
                    href="{{ route('todo.index') }}"
                    class="px-4 py-2 text-sm rounded-md bg-gray-200 dark:bg-zinc-700 text-gray-800 dark:text-gray-200"
                >
                    Annuleren
                </a>

                <button
                    type="submit"
                    class="px-4 py-2 text-sm rounded-md bg-blue-600 text-white hover:bg-blue-700"
                >
                    Opslaan
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
