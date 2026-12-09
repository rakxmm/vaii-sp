<?php

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Photo;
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
    // How many bottles are shown on one page
    private const PER_PAGE = 5;

    // Columns the table can be sorted by. The column name goes straight into SQL, so only these are allowed.
    private const SORT_COLUMNS = ['name', 'vintage', 'quantity', 'rating'];

    /**
     * The collection is available only to logged-in users. A sent form must also carry the CSRF token.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && Csrf::isValid($request);
    }

    /**
     * Displays one page of the user's bottles. Filters, sorting and the page come from the URL,
     * e.g. ?c=collection&search=frank&category=1&sort=vintage&dir=desc&page=2
     */
    public function index(Request $request): Response
    {
        // Filters; an empty value means "all". Anything that is not text (e.g. ?search[]=x) is ignored.
        $search = $request->value('search');
        if (!is_string($search)) {
            $search = '';
        }
        $search = trim($search);

        $country = $request->value('country');
        if (!is_string($country)) {
            $country = '';
        }

        $category = $request->value('category');
        if (!is_string($category)) {
            $category = '';
        }
        $category = (int)$category;

        // The WHERE part of the query is built step by step, the values go separately as parameters
        $where = '`userId` = ?';
        $params = [$this->user->getId()];
        if ($search !== '') {
            $where .= ' AND (`name` LIKE ? OR `producer` LIKE ?)';
            $params[] = '%' . $search . '%'; // name
            $params[] = '%' . $search . '%'; // producer
        }
        if ($country !== '') {
            $where .= ' AND `country` = ?';
            $params[] = $country;
        }
        if ($category > 0) {
            $where .= ' AND `categoryId` = ?';
            $params[] = $category;
        }

        // Sorting
        $sort = $request->value('sort');
        if (!in_array($sort, self::SORT_COLUMNS)) {
            $sort = 'name';
        }
        $dir = 'asc';
        if ($request->value('dir') === 'desc') {
            $dir = 'desc';
        }

        // Paging: count all matching bottles, then load only the bottles of the current page
        $total = Bottle::getCount($where, $params);
        $pages = (int)ceil($total / self::PER_PAGE);
        if ($pages < 1) {
            $pages = 1;
        }
        $page = (int)$request->value('page');
        if ($page < 1) {
            $page = 1;
        }
        if ($page > $pages) {
            $page = $pages;
        }
        $offset = ($page - 1) * self::PER_PAGE;

        $bottles = Bottle::getAll($where, $params, "`$sort` $dir, `name`", self::PER_PAGE, $offset);

        $data = [
            'bottles' => $bottles,
            'categories' => $this->categories(),
            'countries' => $this->countries(),
            'search' => $search,
            'country' => $country,
            'category' => $category,
            'sort' => $sort,
            'dir' => $dir,
            'total' => $total,
            'page' => $page,
            'pages' => $pages
        ];

        // AJAX (filter, sorting or page changed in JavaScript): only the list is sent back, not the whole page
        if ($request->isAjax()) {
            $data['ajax'] = true;
            return $this->html($data, 'list');
        }
        return $this->html($data);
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

        // "Remove photo" checkbox, or a new photo replaces the old one: the old file is deleted from the disk
        $newPhoto = $request->file('photo');
        if ($request->value('removePhoto') === '1' || Photo::isSent($newPhoto)) {
            Photo::delete($bottle->photo);
            $bottle->photo = null;
        }
        $bottle->save();

        // The photo is named by the bottle id (bottle-12.jpg); a new bottle gets its id only in the save above
        if (Photo::isSent($newPhoto)) {
            $bottle->photo = Photo::store($newPhoto, $bottle->id);
            $bottle->save();
        }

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

        $bottle = $this->findBottle($request);
        // The photo file is deleted together with the bottle, so no unused files stay on the disk
        Photo::delete($bottle->photo);
        $bottle->delete();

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

        // The photo is optional; when a file is chosen, it must be a small enough image
        $photo = $request->file('photo');
        if (Photo::isSent($photo)) {
            $photoError = Photo::check($photo);
            if ($photoError !== null) {
                $errors[] = $photoError;
            }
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

    /**
     * Countries of all the user's bottles, each only once, for the country filter.
     */
    private function countries(): array
    {
        $countries = [];
        foreach (Bottle::getAll('`userId` = ?', [$this->user->getId()], '`country`') as $bottle) {
            if (!in_array($bottle->country, $countries)) {
                $countries[] = $bottle->country;
            }
        }
        return $countries;
    }
}
