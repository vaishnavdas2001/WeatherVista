<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function search(Request $request)
    {
        $city = $request->query('city');

        // Redirect to the weather details page
        return redirect()->route('weather.show', ['city' => $city]);
    }

    public function show($city)
    {
        $apiKey = env('OPENWEATHER_API_KEY');  // Retrieve API key from .env
        $url = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units=metric";

        // Fetch weather data
        $response = Http::get($url);

        // Check if the response is valid
        if ($response->successful()) {
            $data = $response->json();

            // Prepare weather details
            $weatherData = [
                'city' => $data['name'],
                'time' => date('h:i A'),
                'temperature' => $data['main']['temp'] . '°C',
                'condition' => $data['weather'][0]['description'],
                'feels_like' => $data['main']['feels_like'] . '°C',
                'humidity' => $data['main']['humidity'] . '%',
                'precipitation' => $data['clouds']['all'] . '%',
                'wind' => $data['wind']['speed'] . ' m/s',
                'sunrise' => date('h:i A', $data['sys']['sunrise']),
                'sunset' => date('h:i A', $data['sys']['sunset']),
                'icon' => "https://openweathermap.org/img/wn/{$data['weather'][0]['icon']}@2x.png"
            ];

            // Display the weather details in the view
            return view('weather', compact('weatherData'));
        } else {
            // Display an error message if city is not found
            return redirect()->back()->with('error', 'City not found. Please try again.');
        }
    }
}
