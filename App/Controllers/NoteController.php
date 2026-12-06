<?php

namespace App\Controllers;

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
     * Notes are available only to logged-in users.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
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
            ),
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

        return $this->html(['note' => $note, 'bottles' => $this->myBottles()], 'form');
    }

    /**
     * Displays the form filled with an existing note.
     */
    public function edit(Request $request): Response
    {
        return $this->html(['note' => $this->findNote($request), 'bottles' => $this->myBottles()], 'form');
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
        $note->setFromRequest($request);

        // The bottle id comes from the form, so it must be checked too
        if (!$this->isMyBottle($note->bottleId)) {
            throw new HttpException(403);
        }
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
            throw new HttpException(404, 'Poznámka sa nenašla.');
        }
        return $note;
    }

    private function isMyBottle(?int $bottleId): bool
    {
        return Bottle::getOne($bottleId)?->userId === $this->user->getId();
    }

    private function myBottles(): array
    {
        return Bottle::getAll('`userId` = ?', [$this->user->getId()], '`name`');
    }
}
