<?php

namespace App\Controllers;

use App\Configuration;
use App\Helpers\Csrf;
use App\Helpers\Validator;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AuthController
 * Login, registration and logout of users.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Login and registration are open to everyone, but a sent form must carry the CSRF token.
     */
    public function authorize(Request $request, string $action): bool
    {
        return Csrf::isValid($request);
    }

    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Shows the login form and logs the user in after it is sent.
     */
    public function login(Request $request): Response
    {
        $message = null;
        if ($request->isPost()) {
            if ($this->app->getAuthenticator()->login($request->value('username'), $request->value('password'))) {
                return $this->redirect($this->url('collection.index'));
            }
            $message = 'Incorrect username or password.';
        }

        return $this->html([
            'message' => $message,
            'username' => $request->value('username')
        ]);
    }

    /**
     * Shows the registration form, creates a new user and logs them in.
     */
    public function register(Request $request): Response
    {
        $message = null;
        if ($request->isPost()) {
            $username = $request->value('username');
            $password = $request->value('password');

            if (!Validator::isText($username, 50) || mb_strlen(trim($username)) < 3) {
                $message = 'Username must be 3 to 50 characters long.';
            } elseif (!Validator::isText($password, 100) || mb_strlen($password) < 6) {
                $message = 'Password must be 6 to 100 characters long.';
            } elseif (User::getCount('`username` = ?', [trim($username)]) > 0) {
                $message = 'This username is already taken.';
            } else {
                $username = trim($username);
                $user = new User();
                $user->username = $username;
                $user->password = password_hash($password, PASSWORD_DEFAULT);
                $user->save();

                $this->app->getAuthenticator()->login($username, $password);
                return $this->redirect($this->url('collection.index'));
            }
        }

        return $this->html([
            'message' => $message,
            'username' => $request->value('username')
        ]);
    }

    /**
     * Logs the user out and returns to the home page.
     */
    public function logout(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }
}
