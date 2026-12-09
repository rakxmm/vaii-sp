<?php

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Validator;
use App\Models\Bottle;
use App\Models\Category;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class CategoryController
 * CRUD over drink categories (category 1:N bottles). Only an admin may manage categories.
 *
 * @package App\Controllers
 */
class CategoryController extends BaseController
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
     * Displays the list of categories.
     */
    public function index(Request $request): Response
    {
        return $this->html([
            'categories' => Category::getAll(orderBy: '`id`')
        ]);
    }

    /**
     * Displays an empty form for a new category.
     */
    public function add(Request $request): Response
    {
        return $this->html([
            'category' => new Category()
        ], 'form');
    }

    /**
     * Displays the form filled with an existing category.
     */
    public function edit(Request $request): Response
    {
        return $this->html([
            'category' => $this->findCategory($request)
        ], 'form');
    }

    /**
     * Creates a new category or updates an existing one, then returns to the list.
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $category = $request->value('id') ? $this->findCategory($request) : new Category();

        // Invalid values are not saved, the form is shown again with the errors
        $errors = $this->validate($request, $category);
        if (count($errors) > 0) {
            return $this->html([
                'category' => $category,
                'errors' => $errors
            ], 'form');
        }

        $category->setFromRequest($request);
        $category->name = trim($category->name);
        $category->save();

        return $this->redirect($this->url('category.index'));
    }

    /**
     * Deletes the category. A category that still has bottles cannot be deleted.
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $category = $this->findCategory($request);

        if (Bottle::getCount('`categoryId` = ?', [$category->id]) > 0) {
            return $this->html([
                'categories' => Category::getAll(orderBy: '`id`'),
                'message' => 'The category "' . $category->name . '" cannot be deleted because it contains bottles.'
            ], 'index');
        }

        $category->delete();
        return $this->redirect($this->url('category.index'));
    }

    /**
     * Checks the category form. Returns a list of error messages; an empty list means everything is OK.
     */
    private function validate(Request $request, Category $category): array
    {
        $errors = [];

        $name = $request->value('name');
        if (!Validator::isText($name, 50)) {
            $errors[] = 'Name is required and can have at most 50 characters.';
        } elseif (Category::getCount('`name` = ? AND `id` <> ?', [trim($name), $category->id ?? 0]) > 0) {
            $errors[] = 'A category with this name already exists.';
        }

        if (!Validator::isText($request->value('description'), 255)) {
            $errors[] = 'Description is required and can have at most 255 characters.';
        }

        return $errors;
    }

    /**
     * Loads the category from ?id=...
     */
    private function findCategory(Request $request): Category
    {
        $category = Category::getOne($request->value('id'));
        if ($category === null) {
            throw new HttpException(404, 'Category not found.');
        }
        return $category;
    }
}
