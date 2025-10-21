class WeatherService {
    private Client $client;
    public function __construct(
        private string $apiKey ='',
        private string $apiUrl = ''
    )
    {
        $this->client = new Client();
         
    }
}