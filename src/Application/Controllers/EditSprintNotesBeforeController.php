<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintNotesBeforeModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintNotesBeforeController
{
    public function __construct(
        private EditSprintNotesBeforeModel $model,
    ) {}

    /**
     * Edit a sprint's (before) notes.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintId = (int) ($request->getAttribute('id') ?? 0);
        $notesBeforeMd = (string) ($data['notesBeforeMd'] ?? '');

        $this->model->setData(
            $sprintId,
            $notesBeforeMd,
        );
    }
}
