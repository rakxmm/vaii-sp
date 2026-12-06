<?php

namespace App\Controllers;

use App\Models\User;
use Framework\Core\BaseController;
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
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && $this->user->isAdmin();
    }

    /**
     * Displays the list of users.
     */
    public function index(Request $request): Response
    {
        return $this->html(['users' => User::getAll(orderBy: '`username`')]);
    }
}
