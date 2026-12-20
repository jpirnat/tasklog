<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintTaskSprintModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintTaskSprintController
{
    public function __construct(
        private EditSprintTaskSprintModel $model,
    ) {}

    /**
     * Edit a sprint task's sprint.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintTaskId = (int) ($request->getAttribute('id') ?? 0);
        $sprintId = (int) ($data['sprintId'] ?? 0);

        $this->model->setData(
            $sprintTaskId,
            $sprintId,
        );
    }
}
