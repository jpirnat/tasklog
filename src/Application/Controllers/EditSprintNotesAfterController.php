<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintNotesAfterModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintNotesAfterController
{
    public function __construct(
        private EditSprintNotesAfterModel $model,
    ) {}

    /**
     * Edit a sprint's (after) notes.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintId = (int) ($request->getAttribute('id') ?? 0);
        $notesAfterMd = (string) ($data['notesAfterMd'] ?? '');

        $this->model->setData(
            $sprintId,
            $notesAfterMd,
        );
    }
}
