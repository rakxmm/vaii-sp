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
 * Handles CRUD over tasting notes. Every note belongs to one bottle.
 *
 * @package App\Controllers
 */
class NoteController extends BaseController
{
    /**
     * Login is not implemented yet.
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Displays all notes, newest first.
     */
    public function index(Request $request): Response
    {
        return $this->html([
            'notes' => Note::getAll(orderBy: '`date` DESC'),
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
            'bottles' => Bottle::getAll(orderBy: '`name`')
            ], 'form');
    }

    /**
     * Displays the form filled with an existing note.
     */
    public function edit(Request $request): Response
    {
        return $this->html([
            'note' => $this->findNote($request),
            'bottles' => Bottle::getAll(orderBy: '`name`')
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
        $note->setFromRequest($request);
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

    private function findNote(Request $request): Note
    {
        $note = Note::getOne($request->value('id'));
        if ($note === null) {
            throw new HttpException(404, 'Poznámka sa nenašla.');
        }
        return $note;
    }
}
