<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditTaskNotesModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditTaskNotesController
{
    public function __construct(
        private EditTaskNotesModel $model,
    ) {}

    /**
     * Edit a task's notes.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $taskId = (int) ($request->getAttribute('id') ?? 0);
        $notesMd = (string) ($data['notesMd'] ?? '');

        $this->model->setData(
            $taskId,
            $notesMd,
        );
    }
}
