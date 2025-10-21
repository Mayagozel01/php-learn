<?php

namespace MJumakuliyeva\WeatherApp;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class WeatherService {
    private Client $client;

    public function __construct(
        private readonly string $apiKey = 'ea7510cdf348e472d24d020cf9040b5a',
        private readonly string $apiUrl = 'https://api.openweathermap.org/data/2.5/weather',
    )
    {
        $this->client = new Client();
    }

    public function getWeather(string $city): array {
        try {
            $response = $this->client->get($this->apiUrl, [
                'query' => [
                    'q' => $city,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                ]
            ]);

            $weatherData = json_decode($response->getBody()->getContents(), true);

            return [
                'city' => $weatherData['name'],
                'temperature' => $weatherData['main']['temp'],
                'description' => $weatherData['weather'][0]['description'],
                'humidity' => $weatherData['main']['humidity']
            ];
        } catch (RequestException $e) {
            // Get the response body to see the actual error
            if ($e->hasResponse()) {
                $errorBody = $e->getResponse()->getBody()->getContents();
                $errorData = json_decode($errorBody, true);
                
                echo "API Error: " . ($errorData['message'] ?? 'Unknown error') . "\n";
                echo "Status Code: " . $e->getResponse()->getStatusCode() . "\n";
                echo "Full error: " . $errorBody . "\n";
            } else {
                echo "Request failed: " . $e->getMessage() . "\n";
            }
            
            throw $e;
        }
    }
}