<x-site-layout>
    <h1 class="text-2xl font-bold mb-4">Weather</h1>

    <form method="GET" action="{{ route('weather') }}" class="flex gap-2 mb-6">
        <input type="text" name="city" value="{{ $city }}" placeholder="City" required
               class="border-gray-300 rounded-md shadow-sm w-64">
        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md">
            Search
        </button>
    </form>

    @if ($error)
        <p class="text-red-600 mb-6">{{ $error }}</p>
    @endif

    @if ($current)
        <div class="bg-white rounded-md shadow-sm p-6 mb-6">
            <h2 class="text-xl font-semibold mb-2">Now in {{ $current['name'] ?? $city }}</h2>
            <p>
                {{ round($current['main']['temp']) }}°C,
                {{ $current['weather'][0]['description'] ?? '' }}
                (humidity {{ $current['main']['humidity'] }}%,
                wind {{ $current['wind']['speed'] ?? '?' }} m/s)
            </p>
        </div>
    @endif

    @if ($forecast)
        <div class="bg-white rounded-md shadow-sm p-6">
            <h2 class="text-xl font-semibold mb-4">Forecast</h2>
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Date</th>
                        <th class="py-2">Temp (°C)</th>
                        <th class="py-2">Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($forecast['list'] as $item)
                        <tr class="border-b last:border-0">
                            <td class="py-2">{{ $item['dt_txt'] }}</td>
                            <td class="py-2">{{ round($item['main']['temp']) }}</td>
                            <td class="py-2">{{ $item['weather'][0]['description'] ?? '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-site-layout>
