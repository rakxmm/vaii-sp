<?php

namespace App\Controllers;

use App\Models\Bottle;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class CollectionController
 * Handles actions related to the user's bottle collection (CRUD over bottles).
 *
 * @package App\Controllers
 */
class CollectionController extends BaseController
{
    /**
     * The collection is available only to logged-in users.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    /**
     * Displays the bottles of the logged-in user.
     */
    public function index(Request $request): Response
    {
        return $this->html([
            'bottles' => Bottle::getAll('`userId` = ?', [$this->user->getId()], '`name`'),
        ]);
    }

    /**
     * Displays an empty form for a new bottle.
     */
    public function add(Request $request): Response
    {
        return $this->html(['bottle' => new Bottle()], 'form');
    }

    /**
     * Displays the form filled with an existing bottle.
     */
    public function edit(Request $request): Response
    {
        return $this->html(['bottle' => $this->findBottle($request)], 'form');
    }

    /**
     * Creates a new bottle or updates an existing one, then returns to the list.
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $bottle = $request->value('id') ? $this->findBottle($request) : new Bottle();
        $bottle->setFromRequest($request);
        $bottle->userId = $this->user->getId();
        $rating = $request->value('rating');
        $bottle->rating = $rating ? (int)$rating : null;
        $bottle->save();

        return $this->redirect($this->url('collection.index'));
    }

    /**
     * Deletes the bottle and returns to the list.
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->findBottle($request)->delete();

        return $this->redirect($this->url('collection.index'));
    }

    /**
     * Loads the bottle from ?id=... Another user's bottle behaves as if it did not exist.
     */
    private function findBottle(Request $request): Bottle
    {
        $bottle = Bottle::getOne($request->value('id'));
        if ($bottle === null || $bottle->userId !== $this->user->getId()) {
            throw new HttpException(404, 'Fľaša sa nenašla.');
        }
        return $bottle;
    }
}
