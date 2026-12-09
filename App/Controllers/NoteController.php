<?php

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Validator;
use App\Models\Bottle;
use App\Models\Note;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class NoteController
 * Handles CRUD over tasting notes. Every note belongs to one bottle, so a user works only with notes of own bottles.
 *
 * @package App\Controllers
 */
class NoteController extends BaseController
{
    /**
     * Notes are available only to logged-in users. A sent form must also carry the CSRF token.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && Csrf::isValid($request);
    }

    /**
     * Displays notes of the user's bottles, newest first.
     */
    public function index(Request $request): Response
    {
        return $this->html([
            'notes' => Note::getAll(
                '`bottleId` IN (SELECT `id` FROM `bottles` WHERE `userId` = ?)',
                [$this->user->getId()],
                '`date` DESC'
            )
        ]);
    }

    /**
     * Displays an empty form; the bottle can be preselected with ?bottleId=...
     */
    public function add(Request $request): Response
    {
        $note = new Note();
        $note->bottleId = (int)$request->value('bottleId');
        $note->date = date('Y-m-d');

        return $this->html([
            'note' => $note,
            'bottles' => $this->myBottles()
        ], 'form');
    }

    /**
     * Displays the form filled with an existing note.
     */
    public function edit(Request $request): Response
    {
        return $this->html([
            'note' => $this->findNote($request),
            'bottles' => $this->myBottles()
        ], 'form');
    }

    /**
     * Creates a new note or updates an existing one, then returns to the list.
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $note = $request->value('id') ? $this->findNote($request) : new Note();

        // Invalid values are not saved, the form is shown again with the errors
        $errors = $this->validate($request);
        if (count($errors) > 0) {
            return $this->html([
                'note' => $note,
                'bottles' => $this->myBottles(),
                'errors' => $errors
            ], 'form');
        }

        $note->setFromRequest($request);
        $note->bottleId = (int)$request->value('bottleId');
        $note->save();

        return $this->redirect($this->url('note.index'));
    }

    /**
     * Deletes the note and returns to the list.
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->findNote($request)->delete();

        return $this->redirect($this->url('note.index'));
    }

    /**
     * Loads the note from ?id=... A note of another user's bottle behaves as if it did not exist.
     */
    private function findNote(Request $request): Note
    {
        $note = Note::getOne($request->value('id'));
        if ($note === null || !$this->isMyBottle($note->bottleId)) {
            throw new HttpException(404, 'Note not found.');
        }
        return $note;
    }

    /**
     * Checks all fields of the note form. Returns a list of error messages; an empty list means everything is OK.
     */
    private function validate(Request $request): array
    {
        $errors = [];

        // The bottle id comes from the form, so it must be one of the user's own bottles
        if (!$this->isMyBottle((int)$request->value('bottleId'))) {
            $errors[] = 'Choose a bottle from your collection.';
        }

        // Dates in the format YYYY-MM-DD can be compared as text
        $date = $request->value('date');
        if (!Validator::isDate($date) || $date > date('Y-m-d')) {
            $errors[] = 'Date must be valid and cannot be in the future.';
        }

        if (!Validator::isText($request->value('taste'), 500)) {
            $errors[] = 'Taste is required and can have at most 500 characters.';
        }
        if (!Validator::isText($request->value('food'), 100)) {
            $errors[] = 'Food pairing is required and can have at most 100 characters.';
        }

        return $errors;
    }

    private function isMyBottle(?int $bottleId): bool
    {
        $bottle = Bottle::getOne($bottleId);
        if ($bottle === null) {
            return false;
        }
        return $bottle->userId === $this->user->getId();
    }

    private function myBottles(): array
    {
        return Bottle::getAll('`userId` = ?', [$this->user->getId()], '`name`');
    }
}
