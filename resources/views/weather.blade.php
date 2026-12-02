<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Weather</title>
</head>
<body>
    <h1>Weather</h1>

    <form method="GET" action="{{ route('weather') }}">
        <input type="text" name="city" value="{{ $city }}" placeholder="City" required>
        <button type="submit">Search</button>
    </form>

    @if ($error)
        <p style="color: red">{{ $error }}</p>
    @endif

    @if ($current)
        <h2>Now in {{ $current['name'] ?? $city }}</h2>
        <p>
            {{ round($current['main']['temp']) }}°C,
            {{ $current['weather'][0]['description'] ?? '' }}
            (humidity {{ $current['main']['humidity'] }}%,
            wind {{ $current['wind']['speed'] ?? '?' }} m/s)
        </p>
    @endif

    @if ($forecast)
        <h2>Forecast</h2>
        <table border="1" cellpadding="4">
            <tr>
                <th>Date</th>
                <th>Temp (°C)</th>
                <th>Description</th>
            </tr>
            @foreach ($forecast['list'] as $item)
                <tr>
                    <td>{{ $item['dt_txt'] }}</td>
                    <td>{{ round($item['main']['temp']) }}</td>
                    <td>{{ $item['weather'][0]['description'] ?? '' }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</body>
</html>
