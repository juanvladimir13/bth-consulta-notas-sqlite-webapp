<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace App\Controllers;

use Google\Client;
use Google\Service\Oauth2;

class CAuth
{
    private Client $client;
    const REDIRECT_URI = 'http://localhost:8080/docente';

    public function __construct()
    {
        $client = new Client();
        $client->setAuthConfig('client_credentials.json');
        $client->setRedirectUri(CAuth::REDIRECT_URI);
        $client->addScope(Oauth2::USERINFO_EMAIL);
    }

    public function loginForm(): void
    {
        $googleAuthUrl = self::getUrl();
        include './templates/login.html';
    }

    public function logIn(string $code = ''): void
    {
        try {
            $token = $this->client->fetchAccessTokenWithAuthCode($code);
            $this->client->setAccessToken($token);

            $oauth = new Oauth2($this->client);
            $user_info = $oauth->userinfo->get();
            $email = $user_info->getEmail();

            $_SESSION['access_token'] = $this->client->getAccessToken();
            $_SESSION['email'] = $email;
            // redirect to home
            header('Location: /');
        } catch (\Exception $e) {
            $this->removeSessionValues();
            header('Location: /login');
        }
    }

    public function removeSessionValues()
    {

    }

    public function logOut()
    {
        // remove values of SESSION
    }

    public static function getUrl(): string
    {
        $client = new Client();
        $client->setAuthConfig('client_credentials.json');
        $client->setRedirectUri(CAuth::REDIRECT_URI);
        $client->addScope(Oauth2::USERINFO_EMAIL);
        return $client->createAuthUrl();
    }
}
