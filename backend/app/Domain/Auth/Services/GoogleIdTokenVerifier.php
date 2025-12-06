<?php
namespace App\Domain\Auth\Services;

use Google_Client;

class GoogleIdTokenVerifier {
    protected Google_Client $client;
    public function __construct()
    {
        $this->client = new Google_Client(['client_id' => config('services.google.client_id')]);
    }

    public function verify(string $idToken): ?array
    {
        $payload = $this->client->verifyIdToken($idToken);

        if ($payload) {
            return $payload; // contains 'email', 'email_verified', 'sub', 'name', etc.
        }

        return null;
    }
}
