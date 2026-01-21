<div class="px-4 py-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Record Blood Pressure</h2>

    @if ($saved)
        <div class="mb-4 p-3 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-lg text-sm">
            Reading saved successfully!
        </div>
    @endif

    <form wire:submit="save" class="space-y-5">
        <div>
            <label for="systolic" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Systolic (mmHg)
            </label>
            <input
                type="number"
                id="systolic"
                wire:model="systolic"
                min="60"
                max="250"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-transparent text-lg"
                placeholder="120"
            >
            @error('systolic')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="diastolic" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Diastolic (mmHg)
            </label>
            <input
                type="number"
                id="diastolic"
                wire:model="diastolic"
                min="40"
                max="150"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg"
                placeholder="80"
            >
            @error('diastolic')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="heart_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Heart Rate (bpm)
            </label>
            <input
                type="number"
                id="heart_rate"
                wire:model="heart_rate"
                min="30"
                max="220"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent text-lg"
                placeholder="70"
            >
            @error('heart_rate')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="measured_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Date & Time
            </label>
            <input
                type="datetime-local"
                id="measured_at"
                wire:model="measured_at"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-lg"
            >
            @error('measured_at')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full py-4 bg-gradient-to-r from-red-500 to-pink-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 text-lg"
        >
            Save Reading
        </button>
    </form>
</div>
