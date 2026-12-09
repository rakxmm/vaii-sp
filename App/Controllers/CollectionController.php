<?php

namespace App\Controllers;

use App\Helpers\Validator;
use App\Models\Bottle;
use App\Models\Category;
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
            'categories' => $this->categories()
        ]);
    }

    /**
     * Displays an empty form for a new bottle.
     */
    public function add(Request $request): Response
    {
        return $this->html([
            'bottle' => new Bottle(),
            'categories' => $this->categories()
        ], 'form');
    }

    /**
     * Displays the form filled with an existing bottle.
     */
    public function edit(Request $request): Response
    {
        return $this->html([
            'bottle' => $this->findBottle($request),
            'categories' => $this->categories()
        ], 'form');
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

        // Invalid values are not saved, the form is shown again with the errors
        $errors = $this->validate($request);
        if (count($errors) > 0) {
            return $this->html([
                'bottle' => $bottle,
                'categories' => $this->categories(),
                'errors' => $errors
            ], 'form');
        }

        $bottle->setFromRequest($request);
        $bottle->userId = $this->user->getId();
        $bottle->categoryId = (int)$request->value('categoryId');
        $bottle->rating = $this->ratingFromRequest($request);
        $bottle->save();

        return $this->redirect($this->url('collection.index'));
    }

    /**
     * AJAX: changes only the rating of one bottle directly in the table and returns the saved rating as JSON.
     */
    public function rate(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $bottle = $this->findBottle($request);
        $bottle->rating = $this->ratingFromRequest($request);
        $bottle->save();

        return $this->json(['rating' => $bottle->rating]);
    }

    /**
     * Deletes the bottle. A normal form submit returns to the list, an AJAX call gets a JSON answer.
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->findBottle($request)->delete();

        if ($request->isAjax()) {
            return $this->json(['deleted' => true]);
        }
        return $this->redirect($this->url('collection.index'));
    }

    /**
     * Reads the rating from the request: empty means "not rated" (null), otherwise it must be 1 to 5.
     */
    private function ratingFromRequest(Request $request): ?int
    {
        $rating = $request->value('rating');
        if ($rating === null || $rating === '') {
            return null;
        }

        if (!Validator::isNumber($rating, 1, 5)) {
            throw new HttpException(400, 'Rating must be between 1 and 5.');
        }
        return (int)$rating;
    }

    /**
     * Checks all fields of the bottle form. Returns a list of error messages; an empty list means everything is OK.
     */
    private function validate(Request $request): array
    {
        $errors = [];

        if (!Validator::isText($request->value('name'), 100)) {
            $errors[] = 'Name is required and can have at most 100 characters.';
        }
        if (!Validator::isText($request->value('producer'), 100)) {
            $errors[] = 'Producer is required and can have at most 100 characters.';
        }
        if (Category::getOne((int)$request->value('categoryId')) === null) {
            $errors[] = 'Choose a category from the list.';
        }
        if (!Validator::isText($request->value('country'), 50)) {
            $errors[] = 'Country is required and can have at most 50 characters.';
        }
        if (!Validator::isNumber($request->value('vintage'), 1900, (int)date('Y'))) {
            $errors[] = 'Vintage must be a number between 1900 and ' . date('Y') . '.';
        }
        if (!Validator::isNumber($request->value('quantity'), 0, 9999)) {
            $errors[] = 'Quantity must be a number between 0 and 9999.';
        }
        if (!Validator::isText($request->value('location'), 100)) {
            $errors[] = 'Storage location is required and can have at most 100 characters.';
        }

        $rating = $request->value('rating');
        if ($rating !== null && $rating !== '' && !Validator::isNumber($rating, 1, 5)) {
            $errors[] = 'Rating must be between 1 and 5.';
        }

        return $errors;
    }

    /**
     * Loads the bottle from ?id=... Another user's bottle behaves as if it did not exist.
     */
    private function findBottle(Request $request): Bottle
    {
        $bottle = Bottle::getOne($request->value('id'));
        if ($bottle === null || $bottle->userId !== $this->user->getId()) {
            throw new HttpException(404, 'Bottle not found.');
        }
        return $bottle;
    }

    private function categories(): array
    {
        return Category::getAll(orderBy: '`id`');
    }
}
