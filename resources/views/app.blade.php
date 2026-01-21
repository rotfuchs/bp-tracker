<x-layouts.app>
    <div class="flex flex-col min-h-screen pb-20">
        <!-- Header -->
        <header class="sticky top-0 z-10 bg-white/80 dark:bg-gray-900/80 backdrop-blur-lg border-b border-gray-200 dark:border-gray-800">
            <div class="px-4 py-4">
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">BP Tracker</h1>
            </div>
        </header>

        <!-- Tab Content -->
        <main class="flex-1 overflow-y-auto" x-data="{ activeTab: 'record' }">
            <div x-show="activeTab === 'record'" x-cloak>
                <livewire:record-form />
            </div>
            <div x-show="activeTab === 'history'" x-cloak>
                <livewire:history />
            </div>
            <div x-show="activeTab === 'chart'" x-cloak>
                <livewire:chart />
            </div>

            <!-- Bottom Tab Navigation -->
            <nav class="fixed bottom-0 inset-x-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 z-20">
                <div class="flex justify-around items-center h-16 max-w-lg mx-auto">
                    <button
                        @click="activeTab = 'record'"
                        :class="activeTab === 'record' ? 'text-red-500' : 'text-gray-400 hover:text-gray-600 dark:hover:text-gray-300'"
                        class="flex flex-col items-center justify-center w-full h-full transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="text-xs mt-1 font-medium">Record</span>
                    </button>
                    <button
                        @click="activeTab = 'history'"
                        :class="activeTab === 'history' ? 'text-red-500' : 'text-gray-400 hover:text-gray-600 dark:hover:text-gray-300'"
                        class="flex flex-col items-center justify-center w-full h-full transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span class="text-xs mt-1 font-medium">History</span>
                    </button>
                    <button
                        @click="activeTab = 'chart'"
                        :class="activeTab === 'chart' ? 'text-red-500' : 'text-gray-400 hover:text-gray-600 dark:hover:text-gray-300'"
                        class="flex flex-col items-center justify-center w-full h-full transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                        </svg>
                        <span class="text-xs mt-1 font-medium">Chart</span>
                    </button>
                </div>
            </nav>
        </main>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-layouts.app>
