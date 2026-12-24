<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintTaskDateCompletedModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintTaskDateCompletedController
{
    public function __construct(
        private EditSprintTaskDateCompletedModel $model,
    ) {}

    /**
     * Edit a sprint task's date completed.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintTaskId = (int) ($request->getAttribute('id') ?? 0);
        $dateCompleted = (string) ($data['dateCompleted'] ?? '');
        $addEntry = (bool) ($data['addEntry'] ?? false);

        $this->model->setData(
            $sprintTaskId,
            $dateCompleted,
            $addEntry,
        );
    }
}
