<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditTaskDateCompletedModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditTaskDateCompletedController
{
    public function __construct(
        private EditTaskDateCompletedModel $model,
    ) {}

    /**
     * Edit a task's date completed.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $taskId = (int) ($request->getAttribute('id') ?? 0);
        $dateCompleted = (string) ($data['dateCompleted'] ?? '');
        $addEntry = (bool) ($data['addEntry'] ?? false);

        $this->model->setData(
            $taskId,
            $dateCompleted,
            $addEntry,
        );
    }
}
