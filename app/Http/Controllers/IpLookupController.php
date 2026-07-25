<?php

namespace App\Http\Controllers;

use App\Services\IpLookupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class IpLookupController extends Controller
{
    public function __construct(
        private readonly IpLookupService $ipLookupService
    ) {
    }

    /**
     * @throws ValidationException
     */
    public function lookup(string $ip): JsonResponse
    {
        Validator::make(
            ['ip' => $ip],
            ['ip' => ['required', 'ip']]
        )->validate();

        return response()->json(
            $this->ipLookupService->lookup($ip)
        );
    }
}
