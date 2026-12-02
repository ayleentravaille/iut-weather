<?php

namespace App\Http\Controllers;

use App\Services\OpenWeatherService;
use Illuminate\Http\Client\HttpClientException;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    /**
     * Display the current weather and the forecast of a city.
     */
    public function index(Request $request, OpenWeatherService $weather)
    {
        $city = trim((string) $request->query('city', ''));
        $current = null;
        $forecast = null;
        $error = null;

        if ($city !== '') {
            try {
                $position = $weather->geocode($city);

                if ($position === null) {
                    $error = 'City not found.';
                } else {
                    $current = $weather->current($position['latitude'], $position['longitude']);
                    $forecast = $weather->forecast($position['latitude'], $position['longitude']);
                }
            } catch (HttpClientException $e) {
                $error = 'The weather service is unavailable (check your OPENWEATHER_API_KEY).';
            }
        }

        return view('weather', compact('city', 'current', 'forecast', 'error'));
    }
}
