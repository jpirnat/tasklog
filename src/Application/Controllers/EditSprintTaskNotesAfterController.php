<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintTaskNotesAfterModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintTaskNotesAfterController
{
    public function __construct(
        private EditSprintTaskNotesAfterModel $model,
    ) {}

    /**
     * Edit a sprint task's (after) notes.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintTaskId = (int) ($request->getAttribute('id') ?? 0);
        $notesAfterMd = (string) ($data['notesAfterMd'] ?? '');

        $this->model->setData(
            $sprintTaskId,
            $notesAfterMd,
        );
    }
}
