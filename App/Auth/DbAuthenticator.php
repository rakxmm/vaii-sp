<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Class DbAuthenticator
 * Logs users in with the username and password stored in the `users` table.
 *
 * @package App\Auth
 */
class DbAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::getAll('`username` = ?', [$username])[0] ?? null;
        if ($user === null || !password_verify($password, $user->password)) {
            return null;
        }

        // New session id after login, so an id someone planted before login is useless (session fixation)
        session_regenerate_id(true);

        // The hash is not needed after login, so it is not kept in the session
        $user->password = null;
        return $user;
    }
}
