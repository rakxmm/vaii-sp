<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class CollectionController
 * Handles actions related to the user's bottle collection.
 *
 * @package App\Controllers
 */
class CollectionController extends BaseController
{
    /**
     * Authorizes controller actions based on the specified action name.
     *
     * Login is not implemented yet, so all actions are authorized unconditionally.
     *
     * @param string $action The action name to authorize.
     * @return bool Returns true, allowing all actions.
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Displays the collection overview with filters and the list of bottles.
     *
     * @return Response The response object containing the rendered HTML for the collection page.
     */
    public function index(Request $request): Response
    {
        return $this->html();
    }
}
