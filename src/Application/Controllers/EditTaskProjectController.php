<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditTaskProjectModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditTaskProjectController
{
    public function __construct(
        private EditTaskProjectModel $model,
    ) {}

    /**
     * Edit a task's project.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $taskId = (int) ($request->getAttribute('id') ?? 0);
        $project = (string) ($data['project'] ?? '');

        $this->model->setData(
            $taskId,
            $project,
        );
    }
}