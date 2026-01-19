<x-layouts.app :title="__('Todo bewerken')">
    <div class="max-w-2xl mx-auto bg-white dark:bg-zinc-900 p-6 rounded-lg shadow">
        <h1 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">
            Todo bewerken
        </h1>

        <form method="POST" action="{{ route('todo.update', $todo) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium">Titel</label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $todo->title) }}"
                    class="w-full rounded-md border-2 border-gray-200"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium">Beschrijving</label>
                <textarea name="description" rows="4" class="w-full rounded-md border-2 border-gray-200">{{ old('description', $todo->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium">Categorie</label>
                <select name="category_id" class="w-full rounded-md border-2 border-gray-200">
                    <option value="">Geen categorie</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected($todo->category_id === $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Categorie</label>
                <select name="category_id" class="w-full rounded-md border-2 border-gray-200">
                    <option value="">Geen categorie</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected($todo->category_id == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Status</label>
                <select name="status" class="w-full rounded-md border-2 border-gray-200">
                    @foreach(['Todo','In Progress','Done'] as $status)
                        <option value="{{ $status }}" @selected($todo->status === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('todo.index') }}" class="px-4 py-2 bg-gray-200 rounded">
                    Terug
                </a>
                <button class="px-4 py-2 bg-blue-600 text-white rounded">
                    Opslaan
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
