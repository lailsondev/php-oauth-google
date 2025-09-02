<?php

namespace app\library;

use Google\Client;
use Google\Exception;
use Google\Service\Oauth2\Userinfo;
use Google_Service_Oauth2;
use GuzzleHttp\Client as GuzzleClient;

class GoogleClient
{
    private Userinfo $data;
    public function __construct(
        public readonly Client $client = new Client()
    ) {}

    /**
     * @throws Exception
     */
    public function init(): void
    {
        $guzClient = new GuzzleClient([
            'curl' => [CURLOPT_SSL_VERIFYPEER => false]
        ]);
        $this->client->setHttpClient($guzClient);
        $this->client->setAuthConfig('credentials.json');
        $this->client->setRedirectUri('http://localhost:8000');
        $this->client->addScope('email');
        $this->client->addScope('profile');
    }

    /**
     * @throws \Google\Service\Exception
     */
    public function authorized(): bool
    {
        if (isset($_GET['code'])) {
            $token = $this->client->fetchAccessTokenWithAuthCode($_GET['code']);
            $this->client->setAccessToken($token['access_token']);

            $googleService = new Google_Service_Oauth2($this->client);
            $this->data = $googleService->userinfo->get();

            return true;
        }
        return false;
    }

    public function getData(): Userinfo
    {
        return $this->data;
    }

    public function genereateAuthLink(): string
    {
        return $this->client->createAuthUrl();
    }
}