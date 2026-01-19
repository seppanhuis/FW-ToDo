<x-layouts.app :title="$todo->title">
    <div class="max-w-4xl mx-auto">
        <!-- Todo Header -->
        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6 mb-6">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $todo->title }}</h1>
                        @if($todo->category)
                            <span class="px-3 py-1 text-sm rounded-full inline-flex items-center gap-2"
                                style="background-color: {{ $todo->category->color }}20; color: {{ $todo->category->color }}">
                                <span class="w-2 h-2 rounded-full" style="background-color: {{ $todo->category->color }}"></span>
                                {{ $todo->category->name }}
                            </span>
                        @endif
                    </div>

                    @if($todo->description)
                        <p class="text-gray-600 dark:text-gray-400 mt-4">{{ $todo->description }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    @php
                        $statusColors = [
                            'Todo' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                            'In Progress' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                            'Done' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                        ];
                    @endphp
                    <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $statusColors[$todo->status] ?? '' }}">
                        {{ $todo->status }}
                    </span>
                </div>
            </div>

            <div class="flex gap-3 pt-4 border-t dark:border-zinc-700">
                <a href="{{ route('todo.index') }}"
                    class="px-4 py-2 text-sm bg-gray-200 dark:bg-zinc-700 text-gray-800 dark:text-gray-200 rounded-md hover:bg-gray-300">
                    ← Terug
                </a>
                <a href="{{ route('todo.edit', $todo) }}"
                    class="px-4 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Bewerken
                </a>
            </div>
        </div>

        <!-- Subtasks Section -->
        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Subtaken</h2>

                @if($todo->subtasks->count() > 0)
                    @php
                        $completedCount = $todo->subtasks->where('completed', true)->count();
                        $totalCount = $todo->subtasks->count();
                        $percentage = ($completedCount / $totalCount) * 100;
                    @endphp
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $completedCount }} / {{ $totalCount }} voltooid
                        </span>
                        <div class="w-32 bg-gray-200 dark:bg-zinc-700 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full transition-all" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ round($percentage) }}%
                        </span>
                    </div>
                @endif
            </div>

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Add Subtask Form -->
            <form method="POST" action="{{ route('subtasks.store', $todo) }}" class="mb-6">
                @csrf
                <div class="flex gap-2">
                    <input
                        type="text"
                        name="title"
                        placeholder="Nieuwe subtaak toevoegen..."
                        class="flex-1 rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                        required
                    >
                    <button
                        type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 whitespace-nowrap">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </button>
                </div>
                @error('title')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </form>

            <!-- Subtasks List -->
            <div class="space-y-2">
                @forelse($todo->subtasks as $subtask)
                    <div class="flex items-center gap-3 p-3 rounded-lg border dark:border-zinc-700 hover:bg-gray-50 dark:hover:bg-zinc-800 transition">
                        <!-- Toggle Checkbox -->
                        <form method="POST" action="{{ route('subtasks.toggle', $subtask) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="flex-shrink-0">
                                <div class="w-5 h-5 rounded border-2 {{ $subtask->completed ? 'bg-green-500 border-green-500' : 'border-gray-300 dark:border-zinc-600' }} flex items-center justify-center">
                                    @if($subtask->completed)
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @endif
                                </div>
                            </button>
                        </form>

                        <!-- Subtask Title -->
                        <span class="flex-1 text-gray-900 dark:text-white {{ $subtask->completed ? 'line-through text-gray-400' : '' }}">
                            {{ $subtask->title }}
                        </span>

                        <!-- Delete Button -->
                        <form method="POST" action="{{ route('subtasks.destroy', $subtask) }}" class="inline"
                            onsubmit="return confirm('Subtaak verwijderen?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:text-red-800 dark:text-red-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="text-center py-12 text-gray-500 dark:text-gray-400">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        <p class="mt-2 text-sm">Nog geen subtaken. Voeg er een toe!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
