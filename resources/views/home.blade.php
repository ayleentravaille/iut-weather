<x-site-layout>
    <div class="text-center py-12">
        <h1 class="text-4xl font-bold mb-4">Weather</h1>
        <p class="mb-8 text-gray-600">Check the current weather and the forecast of any city.</p>

        <form method="GET" action="{{ route('weather') }}" class="flex gap-2 justify-center">
            <input type="text" name="city" placeholder="City" required
                   class="border-gray-300 rounded-md shadow-sm w-64">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md">
                Search
            </button>
        </form>
    </div>
</x-site-layout>
