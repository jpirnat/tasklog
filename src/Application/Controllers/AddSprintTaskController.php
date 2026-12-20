<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\AddSprintTaskModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class AddSprintTaskController
{
    public function __construct(
        private AddSprintTaskModel $model,
    ) {}

    /**
     * Add a sprint task.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintId = (int) ($data['sprintId'] ?? '');
        $taskId = (int) ($data['taskId'] ?? '');

        $this->model->setData(
            $sprintId,
            $taskId,
        );
    }
}
