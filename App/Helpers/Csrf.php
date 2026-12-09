<?php

namespace App\Helpers;

use Framework\Http\Request;

/**
 * Class Csrf
 * Protection against CSRF: another website could send a hidden form to our application in the name of a logged-in
 * user. Every form of our application therefore carries a secret random token stored in the user's session.
 * A POST request without the right token is refused.
 *
 * @package App\Helpers
 */
class Csrf
{
    private const SESSION_KEY = 'csrf_token';

    /**
     * Returns the token of the current session. It is created on the first call.
     */
    public static function token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Checks the request. GET requests only read data, so only POST requests must contain the right token.
     */
    public static function isValid(Request $request): bool
    {
        if (!$request->isPost()) {
            return true;
        }
        $sent = $request->post('csrf_token');
        // hash_equals compares the strings in constant time, so the token cannot be guessed by measuring time
        return is_string($sent) && hash_equals(self::token(), $sent);
    }
}
