<?php

namespace app\library;

use app\model\User;

class Authenticate
{
    public function authGoogle($data): void
    {
        $user = new User;

        $userFound = $user->where('email', $data->email)
            ?? (function() use ($user, $data) {
                $user->insert([
                    'firstName' => $data->givenName,
                    'lastName' => $data->familyName,
                    'email' => $data->email,
                    'avatar' => $data->picture,
                ]);

                return $user->where('email', $data->email);
            })();

        $_SESSION['user'] = $userFound;
        $_SESSION['auth'] = true;

        header('Location:/');
    }


    public function logout(): void
    {
        unset($_SESSION['user'], $_SESSION['auth']);
        header('Location:/');
    }

    private function create($user, $data): bool
    {

    }
}