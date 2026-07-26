<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class IpLookupService
{
    public function lookup(string $ip): array
    {
        $response = Http::timeout(10)
            ->get(
                config('services.ipstack.base_url') . '/' . $ip,
                [
                    'access_key' => config('services.ipstack.access_key'),
                ]
            )
            ->throw()
            ->json();

        return [
            'ip' => $response['ip'] ?? $ip,

            'location' => [
                'city' => $response['city'] ?? null,
                'region' => $response['region_name'] ?? null,
                'country' => $response['country_name'] ?? null,
                'latitude' => $response['latitude'] ?? null,
                'longitude' => $response['longitude'] ?? null,
            ],

            'network' => [
                'connection_type' => $response['connection_type'] ?? null,
                'routing_type' => $response['ip_routing_type'] ?? null,
            ],

            'location_details' => [
                'country_code' => $response['country_code'] ?? null,
                'continent' => $response['continent_name'] ?? null,
                'capital' => $response['location']['capital'] ?? null,
                'calling_code' => $response['location']['calling_code'] ?? null,
                'is_eu' => $response['location']['is_eu'] ?? null,
                'flag' => $response['location']['country_flag'] ?? null,
                'flag_emoji' => $response['location']['country_flag_emoji'] ?? null,
            ],
        ];
    }
}
