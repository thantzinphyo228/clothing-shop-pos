<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class PythonBackendService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('services.python_backend.url'),
            '/'
        );
    }

    public function get(string $endpoint, array $data = [], ?string $token = null)
    {
        return $this->request('get', $endpoint, $data, $token);
    }

    public function post(string $endpoint, array $data = [], ?string $token = null)
    {
        return $this->request('post', $endpoint, $data, $token);
    }

    public function put(string $endpoint, array $data = [], ?string $token = null)
    {
        return $this->request('put', $endpoint, $data, $token);
    }

    public function delete(string $endpoint, ?string $token = null)
    {
        return $this->request('delete', $endpoint, [], $token);
    }

    protected function request(
        string $method,
        string $endpoint,
        array $data = [],
        ?string $token = null
    ) {
        $request = Http::acceptJson()
            ->timeout(10);

        if ($token) {
            $request = $request->withToken($token);
        }

        return $request->{$method}(
            $this->baseUrl . '/' . ltrim($endpoint, '/'),
            $data
        );
    }
}
