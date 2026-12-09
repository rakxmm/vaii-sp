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
        $users = User::getAll('`username` = ?', [$username]);
        if (count($users) === 0) {
            return null;
        }

        $user = $users[0];
        if (!password_verify($password, $user->password)) {
            return null;
        }

        // New session id after login, so an id someone planted before login is useless (session fixation)
        session_regenerate_id(true);

        // The hash is not needed after login, so it is not kept in the session
        $user->password = null;
        return $user;
    }
}
