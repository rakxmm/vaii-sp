<?php

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Validator;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AdminController
 * Administration of the application, available only to users with the admin role.
 *
 * @package App\Controllers
 */
class AdminController extends BaseController
{
    /**
     * Only an admin may enter. A guest is redirected to login, a logged-in user gets 403 Forbidden.
     * A sent form must also carry the CSRF token.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && $this->user->isAdmin() && Csrf::isValid($request);
    }

    /**
     * Displays the list of users.
     */
    public function index(Request $request): Response
    {
        return $this->html([
            'users' => User::getAll(orderBy: '`username`')
        ]);
    }

    /**
     * Displays an empty form for a new user.
     */
    public function add(Request $request): Response
    {
        return $this->html([
            'account' => new User()
        ], 'form');
    }

    /**
     * Displays the form filled with an existing user.
     */
    public function edit(Request $request): Response
    {
        return $this->html([
            'account' => $this->findAccount($request)
        ], 'form');
    }

    /**
     * Creates a new user or updates an existing one, then returns to the list.
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $account = $request->value('id') ? $this->findAccount($request) : new User();

        $errors = $this->validate($request, $account);

        // The typed values are kept, so the form can show them again if something is wrong
        $account->username = trim($request->value('username') ?? '');
        $account->role = $request->value('role');

        if (count($errors) > 0) {
            return $this->html([
                'account' => $account,
                'errors' => $errors
            ], 'form');
        }

        // When editing, an empty password means "keep the old one"
        if ($request->value('password') !== '') {
            $account->password = password_hash($request->value('password'), PASSWORD_DEFAULT);
        }
        $account->save();

        return $this->redirect($this->url('admin.index'));
    }

    /**
     * Checks the user form. Returns a list of error messages; an empty list means everything is OK.
     */
    private function validate(Request $request, User $account): array
    {
        $errors = [];

        $username = $request->value('username');
        if (!Validator::isText($username, 50) || mb_strlen(trim($username)) < 3) {
            $errors[] = 'Username must be 3 to 50 characters long.';
        } elseif (User::getCount('`username` = ? AND `id` <> ?', [trim($username), $account->id ?? 0]) > 0) {
            $errors[] = 'This username is already taken.';
        }

        // A new user must get a password; when editing it is optional
        $password = $request->value('password');
        $isNew = $account->id === null;
        if ($isNew || $password !== '') {
            if (!Validator::isText($password, 100) || mb_strlen($password) < 6) {
                $errors[] = 'Password must be 6 to 100 characters long.';
            }
        }

        $role = $request->value('role');
        if ($role !== 'user' && $role !== 'admin') {
            $errors[] = 'Choose a role from the list.';
        } elseif ($account->id === $this->user->getId() && $role !== 'admin') {
            // Otherwise the admin would lock themselves out of the administration
            $errors[] = 'You cannot remove the administrator role from yourself.';
        }

        return $errors;
    }

    /**
     * Loads the user from ?id=...
     */
    private function findAccount(Request $request): User
    {
        $account = User::getOne($request->value('id'));
        if ($account === null) {
            throw new HttpException(404, 'User not found.');
        }
        return $account;
    }
}
