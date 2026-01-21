<div class="px-4 py-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">History</h2>

    @if ($readings->isEmpty())
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <p class="mt-2 text-gray-500 dark:text-gray-400">No readings yet</p>
            <p class="text-sm text-gray-400 dark:text-gray-500">Start by recording your first blood pressure reading</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($readings as $reading)
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-4 mb-2">
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-block w-3 h-3 rounded-full bg-red-500"></span>
                                    <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $reading->systolic }}</span>
                                </div>
                                <span class="text-gray-400">/</span>
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-block w-3 h-3 rounded-full bg-blue-500"></span>
                                    <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $reading->diastolic }}</span>
                                </div>
                                <span class="text-sm text-gray-500 dark:text-gray-400">mmHg</span>
                            </div>
                            <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                    <span>{{ $reading->heart_rate }} bpm</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $reading->measured_at->format('M j, g:i A') }}</span>
                                </div>
                            </div>
                        </div>
                        <button
                            wire:click="delete({{ $reading->id }})"
                            wire:confirm="Are you sure you want to delete this reading?"
                            class="p-2 text-gray-400 hover:text-red-500 transition-colors"
                        >
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
