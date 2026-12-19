<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintTaskNotesBeforeModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintTaskNotesBeforeController
{
    public function __construct(
        private EditSprintTaskNotesBeforeModel $model,
    ) {}

    /**
     * Edit a sprint task's (before) notes.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintTaskId = (int) ($request->getAttribute('id') ?? 0);
        $notesBeforeMd = (string) ($data['notesBeforeMd'] ?? '');

        $this->model->setData(
            $sprintTaskId,
            $notesBeforeMd,
        );
    }
}
