<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

        <!-- Status Cards -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <!-- Todo -->
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Todo</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $statusCounts['todo'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- In Progress -->
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">In Progress</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $statusCounts['in_progress'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Done -->
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Done</p>
                        <p class="text-3xl font-bold text-green-600">{{ $statusCounts['done'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categorieën Statistieken -->
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Taken per Categorie</h2>
            <div class="space-y-4">
                @forelse($categoryStats as $category)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-4 h-4 rounded-full" style="background-color: {{ $category->color }}"></span>
                            <span class="text-gray-900 dark:text-white">{{ $category->name }}</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="flex-1 bg-gray-200 dark:bg-zinc-700 rounded-full h-2 w-48">
                                @php
                                    $percentage = $totalTodos > 0 ? ($category->todos_count / $totalTodos) * 100 : 0;
                                @endphp
                                <div class="h-2 rounded-full"
                                    style="width: {{ $percentage }}%; background-color: {{ $category->color }}">
                                </div>
                            </div>
                            <span class="text-sm font-semibold text-gray-900 dark:text-white min-w-[3rem] text-right">
                                {{ $category->todos_count }} taken
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400 text-center py-8">Geen categorieën gevonden</p>
                @endforelse
            </div>

            <!-- Quick Links -->
            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-zinc-700">
                <div class="flex gap-4">
                    <a href="{{ route('todo.index') }}"
                        class="flex-1 text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Bekijk Todos
                    </a>
                    <a href="{{ route('todo.create') }}"
                        class="flex-1 text-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Nieuwe Todo
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
